<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SegeraController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/pendaftaran', SegeraController::class)->name('pendaftaran');
        Route::get('/pembayaran-formulir', SegeraController::class)->name('pembayaran-formulir');
        Route::get('/belum-melengkapi', SegeraController::class)->name('belum-melengkapi');
        Route::get('/pembayaran', SegeraController::class)->name('pembayaran');
        Route::get('/pembayaran/tunai', SegeraController::class)->name('pembayaran.tunai');
        Route::get('/siswa', SegeraController::class)->name('siswa');
        Route::get('/daftar-ulang', SegeraController::class)->name('daftar-ulang');
        Route::get('/kegiatan', SegeraController::class)->name('kegiatan');
        Route::get('/konten', SegeraController::class)->name('konten');
        Route::get('/pengaturan', SegeraController::class)->name('pengaturan');
        Route::get('/analisis', SegeraController::class)->name('analisis');
        Route::get('/rekapitulasi', SegeraController::class)->name('rekapitulasi');
        Route::get('/akun', SegeraController::class)->name('akun');
        Route::get('/profil', SegeraController::class)->name('profil');
    });
