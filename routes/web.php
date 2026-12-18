<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DokumentasiFotoController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ProfilePasswordController;
use App\Http\Controllers\Admin\AdminMandorController;
use App\Http\Controllers\Admin\UserManagementController as AdminUserManagementController;
use App\Http\Controllers\Kph\DashboardController;
use App\Http\Controllers\Kph\TargetController;
use App\Http\Controllers\Kph\ExportController;
use App\Http\Controllers\Asper\DashboardController as AsperDashboardController;
use App\Http\Controllers\Asper\ProgresController as AsperProgresController;
use App\Http\Controllers\Krph\ProgresController;
use App\Http\Controllers\Krph\RealisasiController;
use App\Http\Controllers\Krph\RiwayatController;
use Illuminate\Support\Facades\Route;


Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // ============ BERSAMA (SEMUA ROLE YANG SUDAH LOGIN) ============
    // Dipakai oleh sidebar KPH / Asper / KRPH untuk ubah password akun sendiri.
    // Route terpisah dari admin.password.update supaya blade Admin tidak perlu diubah.
    Route::put('/password', [ProfilePasswordController::class, 'update'])->name('password.update');

    // ============ SISI ADMIN ============
    Route::middleware('role:ADMIN')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', AdminUserManagementController::class)->except(['show']);
        Route::resource('mandor', AdminMandorController::class)->except(['index', 'show', 'create', 'edit']);
        Route::put('/password', [ProfilePasswordController::class, 'update'])->name('password.update');
    });

    // ============ SISI KPH ============
    Route::middleware('role:KPH')->prefix('dashboard')->name('kph.')->group(function () {
        Route::get('/ringkasan', [DashboardController::class, 'ringkasan'])->name('ringkasan');
        Route::get('/target', [TargetController::class, 'index'])->name('target');
        Route::post('/target', [TargetController::class, 'store'])->name('target.store');
        Route::get('/export/unduh', [ExportController::class, 'unduh'])->name('export.unduh');
    });

    // ============ SISI ASPER / BKPH (MONITORING SAJA) ============
    Route::middleware('role:ASPER')->prefix('asper')->name('asper.')->group(function () {
        Route::get('/dashboard', [AsperDashboardController::class, 'ringkasan'])->name('dashboard');
        Route::get('/progres', [AsperProgresController::class, 'index'])->name('progres');
    });

    // ============ SISI KRPH ============
    Route::middleware('role:KRPH')->prefix('input')->name('krph.')->group(function () {
        Route::get('/progres', [ProgresController::class, 'index'])->name('progres');
        Route::get('/input', [RealisasiController::class, 'create'])->name('input');
        Route::post('/input', [RealisasiController::class, 'store'])->name('input.store');
        Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
        Route::put('/riwayat/{realisasi}', [RiwayatController::class, 'update'])->name('riwayat.update');
        Route::delete('/riwayat/{realisasi}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');
        Route::get('/export/unduh', [ExportController::class, 'unduh'])->name('export.unduh');
    });

    // ============ BERSAMA (KPH & KRPH) ============
    Route::get('/foto/{dokumentasiFoto}', [DokumentasiFotoController::class, 'show'])->name('foto.show');
});