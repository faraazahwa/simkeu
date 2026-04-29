<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PopulasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeriodeController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==============================
// HALAMAN AWAL
// ==============================
Route::get('/', function () {
    return redirect()->route('login');
});


// ==============================
// ROUTE YANG MEMBUTUHKAN LOGIN
// ==============================
Route::middleware(['auth'])->group(function () {

    // ==============================
    // DASHBOARD
    // ==============================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // ==============================
    // PERIODE
    // ==============================
    Route::get('/periode', [PeriodeController::class, 'index']);
    Route::get('/periode/create', [PeriodeController::class, 'create']);
    Route::post('/periode/store', [PeriodeController::class, 'store']);

    // ==============================
    // LAPORAN
    // ==============================
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan');

    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])
        ->name('laporan.export.pdf');

    Route::get('/laporan/export-tahunan', [LaporanController::class, 'exportTahunan'])
        ->name('laporan.export.tahunan');


    // ==============================
    // TRANSAKSI CRUD
    // ==============================
    Route::resource('transaksi', TransaksiController::class);

    // ==============================
    // POPULASI CRUD
    // ==============================
    Route::resource('populasi', PopulasiController::class);

    Route::post('/populasi/{id}/selesaikan', [PopulasiController::class, 'selesaikan'])
        ->name('populasi.selesaikan');

    Route::post('/populasi/{id}/update-mati', [PopulasiController::class, 'updateMati'])
        ->name('populasi.updateMati');


    // ==============================
    // PENGATURAN
    // ==============================
    Route::get('/pengaturan', [PengaturanController::class, 'index'])
        ->name('pengaturan');

    Route::get('/pengaturan/profil', [PengaturanController::class, 'profil'])
        ->name('pengaturan.profil');

    Route::post('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])
        ->name('pengaturan.profil.update');

    Route::get('/pengaturan/password', [PengaturanController::class, 'password'])
        ->name('pengaturan.password');

    Route::post('/pengaturan/password', [PengaturanController::class, 'updatePassword'])
        ->name('pengaturan.password.update');

    Route::get('/pengaturan/preferensi', [PengaturanController::class, 'preferensi'])
        ->name('pengaturan.preferensi');

    Route::post('/pengaturan/preferensi', [PengaturanController::class, 'updatePreferensi'])
        ->name('pengaturan.preferensi.update');

    Route::get('/pengaturan/bantuan', [PengaturanController::class, 'bantuan'])
        ->name('pengaturan.bantuan');


    // =================
    // PROFILE (SIMPLIFIED FIX)
    // =================
    Route::get('/profile', function () {
    return redirect()->route('pengaturan.profil');
});

    // ==============================
    // OFFLINE PAGE (PWA)
    // ==============================
    Route::get('/offline', function () {
    return view('offline');
});

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});

});


// ==============================
// AUTH ROUTES (LOGIN REGISTER)
// ==============================
require __DIR__.'/auth.php';