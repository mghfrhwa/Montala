<?php

namespace App\Http\Controllers\Krph;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Realisasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $rph = $user->rph()->with('petak')->firstOrFail();

        $query = Realisasi::with(['petak.rph.bkph', 'dokumentasiFoto'])
            ->whereIn('id_petak', $rph->petak->pluck('id_petak'))
            ->where('id_user', $user->id_user);

        if ($bulanTahun = $request->query('bulan')) {
            [$namaBulan, $tahun] = array_pad(explode(' ', $bulanTahun), 2, null);
            $bulanIndex = array_search($namaBulan, ['', 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'], true);
            if ($bulanIndex && $tahun) {
                $query->whereMonth('tanggal_update', $bulanIndex)->whereYear('tanggal_update', $tahun);
            }
        }
        if ($petak = $request->query('petak')) {
            $query->whereHas('petak', fn ($q) => $q->where('kode_petak', $petak));
        }

        $riwayat = $query
            ->orderByDesc('tanggal_update')
            ->orderByDesc('versi_input')
            ->orderByDesc('id_realisasi')
            ->paginate(20)
            ->withQueryString();

        $latestRealisasiIds = Realisasi::whereIn('id_petak', $rph->petak->pluck('id_petak'))
            ->selectRaw('id_petak, MAX(id_realisasi) as latest_id')
            ->groupBy('id_petak')
            ->pluck('latest_id')
            ->toArray();

        return view('krph.riwayat', [
            'rph' => $rph,
            'riwayat' => $riwayat,
            'petakList' => $rph->petak,
            'latestRealisasiIds' => $latestRealisasiIds,
            'mandorList' => $rph->mandor()->where('status_aktif', true)->orderBy('nama_mandor')->get(),
        ]);
    }

    public function update(Request $request, Realisasi $realisasi)
    {
        $this->authorizeAkses($request, $realisasi);
        $this->authorizeVersiTerbaru($realisasi);

        $data = $request->validate([
            'id_mandor' => ['nullable', 'exists:mandor,id_mandor'],
            'tanggal_update' => ['required', 'date'],
            'jumlah_pohon_realisasi' => ['required', 'integer', 'min:0'],
            'catatan_lapangan' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'max:5120'],
        ]);

        $totalPohon = $realisasi->total_pohon_petak ?? 0;

        if ($totalPohon > 0 && $data['jumlah_pohon_realisasi'] > $totalPohon) {
            return back()->withErrors([
                'jumlah_pohon_realisasi' => "Jumlah realisasi ({$data['jumlah_pohon_realisasi']}) tidak boleh melebihi rencana petak ({$totalPohon} pohon).",
            ]);
        }

        $baseline = $realisasi->versiSebelumnya?->jumlah_pohon_realisasi ?? 0;
        if ($data['jumlah_pohon_realisasi'] < $baseline) {
            return back()->withErrors([
                'jumlah_pohon_realisasi' => "Jumlah realisasi tidak boleh lebih kecil dari total sebelumnya ({$baseline} pohon).",
            ]);
        }

        $realisasi->update([
            'id_mandor' => $data['id_mandor'] ?? null,
            'tanggal_update' => $data['tanggal_update'],
            'jumlah_pohon_realisasi' => $data['jumlah_pohon_realisasi'],
            'catatan_lapangan' => $data['catatan_lapangan'] ?? null,
        ]);

        // Ganti foto hanya kalau user unggah foto baru; kalau tidak, foto lama tetap dipakai.
        if ($request->hasFile('foto')) {
            foreach ($realisasi->dokumentasiFoto as $fotoLama) {
                Storage::disk('public')->delete($fotoLama->path_foto);
                $fotoLama->delete();
            }

            $path = $request->file('foto')->store('dokumentasi-foto', 'public');

            $realisasi->dokumentasiFoto()->create([
                'path_foto' => $path,
                'keterangan' => 'Foto sampel pohon terpasang talang',
                'tanggal_upload' => now(),
            ]);
        }

        LogAktivitas::catat($request->user()->id_user, "Mengubah data realisasi petak {$realisasi->petak->kode_petak}");

        return redirect()->route('krph.riwayat')
            ->with('status', "Data realisasi petak {$realisasi->petak->kode_petak} berhasil diperbarui.");
    }

    public function destroy(Request $request, Realisasi $realisasi)
    {
        $this->authorizeAkses($request, $realisasi);
        $this->authorizeVersiTerbaru($realisasi);

        $kodePetak = $realisasi->petak->kode_petak;

        foreach ($realisasi->dokumentasiFoto as $foto) {
            Storage::disk('public')->delete($foto->path_foto);
            $foto->delete();
        }

        $realisasi->delete();

        LogAktivitas::catat($request->user()->id_user, "Menghapus data realisasi petak {$kodePetak}");

        return redirect()->route('krph.riwayat')
            ->with('status', "Data realisasi petak {$kodePetak} berhasil dihapus.");
    }

    private function authorizeAkses(Request $request, Realisasi $realisasi): void
    {
        $user = $request->user();
        abort_unless($realisasi->id_user === $user->id_user, 403);
        abort_unless($realisasi->petak->id_rph === $user->id_rph, 403);
    }

    private function authorizeVersiTerbaru(Realisasi $realisasi): void
    {
        $isTerbaru = ! Realisasi::where('id_petak', $realisasi->id_petak)
            ->where('id_realisasi_sebelumnya', $realisasi->id_realisasi)
            ->exists();

        abort_unless($isTerbaru, 403, 'Hanya data terbaru untuk petak ini yang bisa diedit/dihapus.');
    }
}