<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PopulasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\ProfileController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman awal
Route::get('/', function () {
    return redirect()->route('login');
});

// Semua route yang butuh login
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Laporan (TAB system)
    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan');

    // Action tambahan laporan
    Route::get('/laporan/export/pdf', [LaporanController::class, 'exportPdf'])
    ->name('laporan.export.pdf');
    Route::get('/laporan/export-tahunan', 
    [App\Http\Controllers\LaporanController::class, 'exportTahunan'])->name('laporan.export.tahunan');

    // Pengaturan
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

    // Transaksi CRUD
    Route::resource('transaksi', TransaksiController::class);

    // Populasi CRUD
    Route::resource('populasi', PopulasiController::class);

    // Action tambahan populasi
    Route::post('/populasi/{id}/selesaikan', [PopulasiController::class, 'selesaikan'])
        ->name('populasi.selesaikan');

    Route::post('/populasi/{id}/update-mati', [PopulasiController::class, 'updateMati'])
        ->name('populasi.updateMati');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    Route::view('/offline', 'offline');
});

require __DIR__.'/auth.php';