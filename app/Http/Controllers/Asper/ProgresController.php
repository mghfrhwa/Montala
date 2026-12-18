<?php

namespace App\Http\Controllers\Asper;

use App\Http\Controllers\Controller;
use App\Models\Realisasi;
use Illuminate\Http\Request;

class ProgresController extends Controller
{
    public function index(Request $request)
    {
        $idBkph = $request->user()->id_bkph;

        abort_unless($idBkph, 403, 'Akun ASPER ini belum terhubung ke BKPH manapun. Hubungi admin.');

        // hanya baca, tidak ada create/store — sesuai peran ASPER
        $progres = Realisasi::whereHas('petak.rph', fn ($q) => $q->where('id_bkph', $idBkph))
            ->with(['petak.rph', 'user', 'dokumentasiFoto'])
            ->latest('tanggal_update')
            ->paginate(20);

        return view('asper.progres', compact('progres'));
    }
}