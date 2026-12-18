<?php

namespace App\Http\Controllers\Asper;

use App\Http\Controllers\Controller;
use App\Models\Bkph;
use App\Models\Realisasi;
use App\Models\Target;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /**
     * Ringkasan & progres per petak untuk ASPER — sama seperti Kph\DashboardController,
     * tapi di-scope ke 1 BKPH saja (milik user login), dan drill-down bulanan ke RPH,
     * bukan ke BKPH lagi (karena ASPER cuma menaungi 1 BKPH).
     *
     * PENTING soal TARGET: input target hanya ada di level BKPH (lihat Kph\TargetController,
     * yang selalu menyimpan level_target = 'BKPH'). Tidak pernah ada baris Target dengan
     * level_target = 'RPH' yang dibuat di mana pun. Karena itu, target per RPH di sini
     * DIPECAH SECARA PROPORSIONAL dari target BKPH, berdasarkan porsi kapasitas
     * (total_pohon) tiap RPH terhadap total kapasitas BKPH — bukan diambil dari tabel
     * Target langsung.
     */
    public function ringkasan(Request $request)
    {
        $idBkph = $request->user()->id_bkph;

        abort_unless($idBkph, 403, 'Akun ASPER ini belum terhubung ke BKPH manapun. Hubungi admin.');

        $bkph = Bkph::with([
            'rph.petak.realisasi' => fn ($q) => $q->valid()->orderByDesc('tanggal_update')->orderByDesc('versi_input'),
        ])->findOrFail($idBkph);

        $bulan = (int) now()->month;
        $tahun = (int) now()->year;

        $rphList = $bkph->rph;

        // ambil realisasi TERBARU per petak (versi valid terakhir)
        $totalPetak = 0;
        $petakSelesai = 0;
        $petakRendah = 0;
        $rphRows = [];

        foreach ($rphList as $rph) {
            $totalRealPohonRph = 0;
            $totalTargetPohonRph = 0; // kapasitas (total_pohon) RPH ini, dipakai utk proporsi

            foreach ($rph->petak as $petak) {
                $totalPetak++;
                $latest = $petak->realisasi->first();
                $persen = $latest ? (float) $latest->persentase_capaian : 0;

                if ($latest) {
                    $totalRealPohonRph += $latest->jumlah_pohon_realisasi;
                }
                $totalTargetPohonRph += $petak->total_pohon ?? 0;

                if ($persen >= 80) {
                    $petakSelesai++;
                } elseif ($persen < 40 && $latest) {
                    $petakRendah++;
                }
            }

            $rphRows[] = [
                'rph' => $rph,
                'realisasi_persen' => $totalTargetPohonRph > 0
                    ? round($totalRealPohonRph / $totalTargetPohonRph * 100, 1)
                    : 0,
                'realisasi_pohon' => $totalRealPohonRph,
                'target_pohon' => $totalTargetPohonRph, // kapasitas RPH (dasar pembagian proporsi)
            ];
        }

        $totalTargetPohon = collect($rphRows)->sum('target_pohon'); // total kapasitas BKPH ini

        // satu-satunya sumber target: level BKPH, bulan berjalan
        $targetBkphBulanIni = Target::where('level_target', 'BKPH')
            ->where('id_bkph', $idBkph)
            ->where('periode_bulan', $bulan)
            ->where('periode_tahun', $tahun)
            ->first();

        // sisipkan target_persen per RPH: sama persis dengan target_persen BKPH,
        // karena pembagian proporsional berdasarkan kapasitas otomatis menghasilkan
        // persentase target yang seragam di semua RPH turunannya.
        $rphRows = collect($rphRows)->map(function ($row) use ($targetBkphBulanIni) {
            $row['target_persen'] = $targetBkphBulanIni?->target_persen;

            return $row;
        })->all();

        $petakIdsBkph = $rphList->flatMap(fn ($rph) => $rph->petak->pluck('id_petak'));

        $totalRealisasiPohonBulanIni = $this->totalRealisasiPohon($petakIdsBkph, $bulan, $tahun);

        // grafik realisasi vs target Jan..Des (di-scope ke BKPH ini)
        $chart = [];
        $namaBulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        // target BKPH per bulan, diambil sekali untuk seluruh tahun (hindari query berulang di dalam loop)
        $targetBkphPerBulan = Target::where('level_target', 'BKPH')
            ->where('id_bkph', $idBkph)
            ->where('periode_tahun', $tahun)
            ->get()
            ->keyBy('periode_bulan');

        // rincian per-RPH untuk setiap bulan (dipakai saat bar bulan di grafik diklik)
        $chartRincian = [];

        for ($m = 1; $m <= 12; $m++) {
            $targetBulanIni = $targetBkphPerBulan->get($m);
            $targetPersenBulanIni = $targetBulanIni ? round($targetBulanIni->target_persen) : 0;

            $real = null;
            if ($m <= $bulan) {
                $realPohon = $this->totalRealisasiPohon($petakIdsBkph, $m, $tahun);
                $real = $totalTargetPohon > 0 ? round($realPohon / $totalTargetPohon * 100) : 0;
            }

            $chart[] = [
                'label' => $namaBulan[$m - 1],
                'target' => $targetPersenBulanIni,
                'real' => $real,
            ];

            // rincian per RPH untuk bulan ke-$m
            // target: sama persentasenya dengan target BKPH (hasil pemecahan proporsional)
            // real: realisasi asli RPH tsb, dihitung tanpa double-count
            $rowsBulanIni = [];
            foreach ($rphList as $rph) {
                $rphRowRef = collect($rphRows)->firstWhere('rph.id_rph', $rph->id_rph);
                $totalTargetPohonRph = $rphRowRef['target_pohon'] ?? 0;

                $petakIdsRph = $rph->petak->pluck('id_petak');
                $realPohonRphBulanIni = $m <= $bulan
                    ? $this->totalRealisasiPohon($petakIdsRph, $m, $tahun)
                    : 0;

                $rowsBulanIni[] = [
                    'nama' => $rph->nama_rph,
                    'target' => $targetPersenBulanIni,
                    'real' => $m <= $bulan
                        ? ($totalTargetPohonRph > 0 ? round($realPohonRphBulanIni / $totalTargetPohonRph * 100, 1) : 0)
                        : null,
                ];
            }
            $chartRincian[$m] = $rowsBulanIni;
        }

        return view('asper.ringkasan', [
            'bkph' => $bkph,
            'totalPetak' => $totalPetak,
            'rphCount' => $rphList->count(),
            'petakSelesai' => $petakSelesai,
            'petakRendah' => $petakRendah,
            'realisasiBulanIni' => $totalRealisasiPohonBulanIni,
            'targetPohonBulanIni' => $totalTargetPohon,
            'rphRows' => $rphRows,
            'chart' => $chart,
            'chartRincian' => $chartRincian,
        ]);
    }

    /**
     * Ambil total realisasi pohon untuk sekumpulan petak pada bulan & tahun tertentu.
     *
     * PENTING: setiap baris "realisasi" menyimpan TOTAL AKUMULASI per petak (bukan
     * penambahan per input — lihat Krph\RealisasiController::store()), sehingga TIDAK
     * BOLEH langsung di-sum semua baris dalam bulan tsb (akan double count kalau satu
     * petak diinput lebih dari sekali dalam bulan yang sama). Ambil hanya baris dengan
     * versi_input tertinggi per petak, baru dijumlahkan antar petak.
     *
     * Logika ini identik dengan Kph\TargetController::totalRealisasiPohon(), disatukan
     * di sini supaya perhitungan grafik Asper konsisten dengan sisi Kph.
     */
    private function totalRealisasiPohon(Collection $petakIds, int $bulan, int $tahun): int
    {
        return Realisasi::valid()
            ->whereIn('id_petak', $petakIds)
            ->whereMonth('tanggal_update', $bulan)
            ->whereYear('tanggal_update', $tahun)
            ->get()
            ->groupBy('id_petak')
            ->map(fn ($rows) => $rows->sortByDesc('versi_input')->first())
            ->sum('jumlah_pohon_realisasi');
    }
}