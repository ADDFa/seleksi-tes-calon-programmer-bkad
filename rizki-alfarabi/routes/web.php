<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\TanggapanController;
use App\Http\Controllers\RekapLaporanController;

// Public routes
Route::get('/', [LaporanController::class, 'index'])->name('home');
Route::get('/laporans', [LaporanController::class, 'index'])->name('laporans.index');
Route::get('/laporans/{laporan}', [LaporanController::class, 'show'])->name('laporans.show');

// API routes for public
Route::get('/api/laporans', [LaporanController::class, 'index'])->name('api.laporans.index');
Route::get('/api/laporans/{laporan}', [LaporanController::class, 'show'])->name('api.laporans.show');

// Auth routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware(['auth'])->group(function () {

    // Admin only routes
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('kategoris', KategoriController::class);
        Route::resource('laporans', LaporanController::class)->except(['index', 'show']);
        Route::delete('/tanggapans/{tanggapan}', [TanggapanController::class, 'destroy'])->name('tanggapans.destroy');
    });
    Route::resource('kategoris', KategoriController::class);
    Route::resource('laporans', LaporanController::class);
    // Admin & Petugas routes
    Route::middleware(['role:admin,petugas'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/rekap-laporan', [RekapLaporanController::class, 'index'])->name('rekap.index');
        Route::post('/tanggapans', [TanggapanController::class, 'store'])->name('tanggapans.store');
        Route::put('/tanggapans/{tanggapan}', [TanggapanController::class, 'update'])->name('tanggapans.update');
    });
});
