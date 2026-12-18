<?php

namespace App\Http\Controllers;

use App\Models\DokumentasiFoto;
use Illuminate\Http\Request;

class DokumentasiFotoController extends Controller
{
    /**
     * Tampilkan detail satu foto dokumentasi (dipakai dari progres per petak,
     * riwayat input, maupun aktivitas input terbaru di halaman export KPH).
     * KPH boleh lihat semua foto; KRPH hanya foto di wilayah RPH-nya sendiri.
     *
     * Dipanggil lewat fetch() untuk ditampilkan sebagai popup (JSON),
     * tapi tetap bisa dibuka sebagai halaman penuh kalau diakses langsung.
     */
    public function show(Request $request, DokumentasiFoto $dokumentasiFoto)
    {
        $user = $request->user();
        $realisasi = $dokumentasiFoto->realisasi()->with('petak.rph.bkph', 'user')->firstOrFail();

        if ($user->isKrph() && $realisasi->petak->id_rph !== $user->id_rph) {
            abort(403);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'url'                    => $dokumentasiFoto->url,
                'keterangan'             => $dokumentasiFoto->keterangan ?? 'Dokumentasi lapangan',
                'tanggal_upload'         => $dokumentasiFoto->tanggal_upload->translatedFormat('d M Y, H:i') . ' WIB',
                'diunggah_oleh'          => $realisasi->user?->nama,
                'kode_petak'             => $realisasi->petak?->kode_petak,
                'nama_rph'               => $realisasi->petak?->rph?->nama_rph,
                'nama_bkph'              => $realisasi->petak?->rph?->bkph?->nama_bkph,
                'persentase_capaian'     => $realisasi->persentase_capaian,
                'jumlah_pohon_realisasi' => $realisasi->jumlah_pohon_realisasi,
                'total_pohon_petak'      => $realisasi->total_pohon_petak,
                'catatan_lapangan'       => $realisasi->catatan_lapangan,
            ]);
        }

        return view('foto.show', compact('dokumentasiFoto', 'realisasi'));
    }
}