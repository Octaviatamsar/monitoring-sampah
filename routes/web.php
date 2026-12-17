<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registrasi', [MasyarakatController::class, 'index'])->name('masyarakat.index');
Route::post('/registrasi', [MasyarakatController::class, 'store'])->name('masyarakat.store');

// Route Login
Route::get('/login', [MasyarakatController::class, 'showLogin'])->name('login');
Route::post('/login', [MasyarakatController::class, 'login'])->name('login.process');
Route::post('/logout', [MasyarakatController::class, 'logout'])->name('logout');

// Route Halaman Lapor Sampah (Hanya bisa diakses jika sudah login session)
Route::middleware(['checkMasyarakatSession'])->group(function () {
    // Halaman Form Lapor
    Route::get('/lapor-sampah', [LaporanController::class, 'index'])->name('lapor.index');

    // Proses Simpan Laporan
    Route::post('/lapor-sampah', [LaporanController::class, 'store'])->name('lapor.store');

    // Riwayat Laporan Masyarakat
    Route::get('/riwayat-laporan', [LaporanController::class, 'history'])->name('lapor.history');
});

Route::get('/admin', function () {
    return redirect()->route('admin.dashboard');
});
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('admin.login.process');

Route::prefix('admin')->name('admin.')->middleware('checkAdminSession')->group(function () {
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/peta-laporan', [AdminController::class, 'peta'])->name('peta');
    Route::get('/perhitungan-vikor', [AdminController::class, 'vikor'])->name('vikor');

    Route::get('/laporan/detail/{id}', [AdminController::class, 'detailLaporan'])->name('laporan.detail');
    Route::post('/laporan/update-status/{id}', [AdminController::class, 'updateStatus'])->name('laporan.status');
    Route::get('/perhitungan-wp', [AdminController::class, 'wp'])->name('wp');
    Route::get('/perbandingan-metode', [AdminController::class, 'perbandingan'])->name('perbandingan');
});
