<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\Admin\KategoriLaporanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\TanggapanController;

// Route testing sederhana
Route::get('/halo', function () {
    return 'Halo Dunia! Selamat datang di sistem laporan.';
});

// Halaman rekap bulanan
Route::get('/rekap-bulanan', [RekapController::class, 'index'])
    ->name('rekap.bulanan');

// Dashboard (contoh dengan auth)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

// Grup route ADMIN (CRUD Soal 6) - hanya untuk yang sudah login
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // CRUD Kategori Laporan
    Route::resource('kategori-laporan', KategoriLaporanController::class);

    // CRUD Laporan
    Route::resource('laporan', LaporanController::class);

    // CRUD Tanggapan (khusus petugas)
    Route::resource('tanggapan', TanggapanController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy'
    ]);
});

// Halaman utama (opsional, kalau mau welcome page)
Route::get('/', function () {
    return view('welcome');
});