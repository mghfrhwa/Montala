<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mandor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminMandorController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);

        Mandor::create($validated + ['status_aktif' => $request->boolean('status_aktif', true)]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Mandor '{$validated['nama_mandor']}' berhasil ditambahkan.");
    }

    public function update(Request $request, Mandor $mandor): RedirectResponse
    {
        $validated = $this->validateData($request);

        $mandor->update($validated + ['status_aktif' => $request->boolean('status_aktif')]);

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Mandor '{$mandor->nama_mandor}' berhasil diperbarui.");
    }

    public function destroy(Mandor $mandor): RedirectResponse
    {
        // Pengganti cek stokGetah() di lageta — di montala riwayat mandor ada di tabel Realisasi.
        if ($mandor->realisasi()->exists()) {
            return redirect()
                ->route('admin.users.index')
                ->withErrors(['mandor' => "'{$mandor->nama_mandor}' masih punya riwayat realisasi, tidak bisa dihapus. Nonaktifkan saja."]);
        }

        $nama = $mandor->nama_mandor;
        $mandor->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', "Mandor '{$nama}' berhasil dihapus.");
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'nama_mandor' => ['required', 'string', 'max:100'],
            'id_rph'      => ['required', 'integer', 'exists:rph,id_rph'],
        ]);
    }
}