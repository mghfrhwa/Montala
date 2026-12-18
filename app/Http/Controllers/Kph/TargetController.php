<?php

namespace App\Http\Controllers\Kph;

use App\Http\Controllers\Controller;
use App\Models\Bkph;
use App\Models\Realisasi;
use App\Models\Rph;
use App\Models\Target;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    /**
     * Ambil total realisasi pohon untuk sekumpulan petak pada bulan & tahun tertentu.
     *
     * PENTING: karena setiap baris "realisasi" sekarang menyimpan TOTAL AKUMULASI
     * (bukan penambahan per input — lihat RealisasiController::store()), maka
     * kita TIDAK BOLEH menjumlahkan (sum) semua baris dalam bulan tersebut,
     * karena itu akan menghitung ganda (double count) untuk petak yang
     * diinput lebih dari sekali dalam bulan yang sama.
     *
     * Yang benar: ambil HANYA versi/baris terakhir (realisasi kumulatif terbaru)
     * per petak dalam bulan itu, baru dijumlahkan antar petak.
     */
    private function totalRealisasiPohon($petakIds, int $bulan, int $tahun): int
    {
        return Realisasi::valid()
            ->whereIn('id_petak', $petakIds)
            ->whereMonth('tanggal_update', $bulan)
            ->whereYear('tanggal_update', $tahun)
            ->get()
            ->groupBy('id_petak')
            // untuk tiap petak, ambil baris dengan versi_input tertinggi (paling baru / paling akumulatif)
            ->map(fn ($rows) => $rows->sortByDesc('versi_input')->first())
            ->sum('jumlah_pohon_realisasi');
    }

    public function index(Request $request)
    {
        $tahun = (int) $request->query('tahun', now()->year);
        $bulanBerjalan = (int) now()->month;

        $bkphList = Bkph::orderBy('nama_bkph')->get();

        // tabel target tahunan per BKPH (12 kolom bulan)
        $rows = $bkphList->map(function ($bkph) use ($tahun, $bulanBerjalan) {
            // id petak & total kapasitas pohon BKPH ini, dihitung sekali saja (bukan per bulan)
            $petakIds = $bkph->rph()->with('petak')->get()->flatMap->petak->pluck('id_petak');
            $totalKapasitasPohon = $bkph->rph()->with('petak')->get()->flatMap->petak->sum('total_pohon');

            $bulanData = [];
            for ($m = 1; $m <= 12; $m++) {
                $target = Target::where('level_target', 'BKPH')
                    ->where('id_bkph', $bkph->id_bkph)
                    ->where('periode_bulan', $m)->where('periode_tahun', $tahun)
                    ->first();

                $status = $m < $bulanBerjalan ? 'lalu' : ($m === $bulanBerjalan ? 'berjalan' : 'depan');

                $targetPohon = $target?->jumlah_target_pohon;
                $realisasiPohon = null;
                $realisasiPersen = null;

                if ($status !== 'depan') {
                    $realisasiPohon = $this->totalRealisasiPohon($petakIds, $m, $tahun);

                    // persentase capaian = realisasi pohon dibagi TARGET pohon bulan itu (bukan total kapasitas)
                    $realisasiPersen = ($targetPohon && $targetPohon > 0)
                        ? round($realisasiPohon / $targetPohon * 100)
                        : 0;
                }

                $bulanData[$m] = [
                    'status' => $status,
                    'target_pohon' => $targetPohon,
                    'target_persen' => $target?->target_persen,
                    'realisasi_pohon' => $realisasiPohon,
                    'realisasi_persen' => $realisasiPersen,
                ];
            }

            return ['bkph' => $bkph, 'bulan' => $bulanData, 'total_kapasitas_pohon' => $totalKapasitasPohon];
        });

        // rincian target per RPH untuk BKPH terpilih
        $bkphPickId = (int) $request->query('bkph', $bkphList->first()?->id_bkph);
        $rphList = Rph::where('id_bkph', $bkphPickId)->with('petak')->orderBy('nama_rph')->get()->map(function ($rph) use ($bulanBerjalan, $tahun) {
            $target = Target::where('level_target', 'RPH')->where('id_rph', $rph->id_rph)
                ->where('periode_bulan', $bulanBerjalan)->where('periode_tahun', $tahun)->first();

            $targetPohon = $target?->jumlah_target_pohon;
            $totalRealPohon = $this->totalRealisasiPohon($rph->petak->pluck('id_petak'), $bulanBerjalan, $tahun);

            return [
                'rph' => $rph,
                'target_pohon' => $targetPohon,
                'target_persen' => $target?->target_persen,
                'realisasi_pohon' => $totalRealPohon,
                'realisasi_persen' => ($targetPohon && $targetPohon > 0) ? round($totalRealPohon / $targetPohon * 100) : 0,
            ];
        });

        return view('kph.target', [
            'tahun' => $tahun,
            'bulanBerjalan' => $bulanBerjalan,
            'rows' => $rows,
            'bkphList' => $bkphList,
            'bkphPickId' => $bkphPickId,
            'rphList' => $rphList,
        ]);
    }

    /**
     * Simpan perubahan target (bulan mendatang, level BKPH) — upsert per BKPH+bulan.
     * Payload: target[<id_bkph>][<bulan>] = jumlah pohon
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tahun' => ['required', 'integer'],
            'target' => ['required', 'array'],
            'target.*.*' => ['nullable', 'integer', 'min:0'],
        ]);

        // cache total kapasitas pohon per BKPH supaya tidak query berulang
        $kapasitasCache = [];

        foreach ($data['target'] as $idBkph => $bulanPohon) {
            if (! isset($kapasitasCache[$idBkph])) {
                $bkph = Bkph::find($idBkph);
                $kapasitasCache[$idBkph] = $bkph
                    ? $bkph->rph()->with('petak')->get()->flatMap->petak->sum('total_pohon')
                    : 0;
            }
            $totalKapasitas = $kapasitasCache[$idBkph];

            foreach ($bulanPohon as $bulan => $jumlahPohon) {
                if ($jumlahPohon === null || $jumlahPohon === '') {
                    continue;
                }

                $jumlahPohon = (int) $jumlahPohon;
                $targetPersen = $totalKapasitas > 0 ? round($jumlahPohon / $totalKapasitas * 100, 2) : 0;

                Target::updateOrCreate(
                    ['level_target' => 'BKPH', 'id_bkph' => $idBkph, 'periode_bulan' => $bulan, 'periode_tahun' => $data['tahun']],
                    [
                        'id_user' => $request->user()->id_user,
                        'jumlah_target_pohon' => $jumlahPohon,
                        'target_persen' => $targetPersen,
                        'status_periode' => 'Mendatang',
                    ]
                );
            }
        }

        return redirect()->route('kph.target', ['tahun' => $data['tahun']])->with('status', 'Target berhasil disimpan.');
    }
}