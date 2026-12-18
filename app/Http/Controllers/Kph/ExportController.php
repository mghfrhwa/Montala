<?php

namespace App\Http\Controllers\Kph;

use App\Http\Controllers\Controller;
use App\Models\Rph;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    /**
     * Ekspor progres realisasi per petak (untuk 1 RPH) ke CSV.
     * KPH  : bebas ekspor RPH manapun.
     * KRPH : hanya boleh ekspor RPH miliknya sendiri.
     */
    public function unduh(Request $request): StreamedResponse
    {
        $request->validate([
            'id_rph' => ['required', 'exists:rph,id_rph'],
        ]);

        $user = $request->user();
        $idRph = (int) $request->query('id_rph');

        // KRPH hanya boleh export RPH miliknya sendiri, cegah akses via ubah parameter URL
        if ($user->isKrph()) {
            abort_unless($user->id_rph === $idRph, 403, 'Anda hanya dapat mengekspor data RPH Anda sendiri.');
        }

        $rph = Rph::with('petak.realisasi')->findOrFail($idRph);

        $filename = 'realisasi-' . str($rph->kode_rph)->slug() . '-' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(function () use ($rph) {
            $out = fopen('php://output', 'w');

            fputcsv($out, [
                'Kode Petak', 'Total Pohon Rencana', 'Realisasi Terakhir (Pohon)',
                'Persentase Capaian', 'Status Validasi', 'Tanggal Update',
            ]);

            foreach ($rph->petak as $petak) {
                $latest = $petak->realisasi->sortByDesc('tanggal_update')->first();

                fputcsv($out, [
                    $petak->kode_petak,
                    $petak->total_pohon ?? 0,
                    $latest?->jumlah_pohon_realisasi ?? 0,
                    $latest ? $latest->persentase_capaian . '%' : '0%',
                    $latest?->status_validasi ?? 'Belum diinput',
                    $latest?->tanggal_update?->translatedFormat('d M Y') ?? '-',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}