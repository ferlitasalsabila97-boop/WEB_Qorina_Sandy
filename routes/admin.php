<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PembayaranFormulirController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\SegeraController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        /* Pendaftaran */
        Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran');
        Route::get('/pendaftaran/belum-melengkapi', [PendaftaranController::class, 'belumMelengkapi'])->name('belum-melengkapi');
        Route::get('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
        Route::post('/pendaftaran/{pendaftaran}/terima', [PendaftaranController::class, 'terima'])->name('pendaftaran.terima');
        Route::post('/pendaftaran/{pendaftaran}/perlu-perbaikan', [PendaftaranController::class, 'perluPerbaikan'])->name('pendaftaran.perlu-perbaikan');
        Route::post('/pendaftaran/{pendaftaran}/tolak-kuota', [PendaftaranController::class, 'tolakKuota'])->name('pendaftaran.tolak-kuota');
        Route::post('/pendaftaran/{pendaftaran}/berkas-fisik', [PendaftaranController::class, 'berkasFisik'])->name('pendaftaran.berkas-fisik');

        /* Verifikasi pembayaran biaya formulir */
        Route::get('/pembayaran-formulir', [PembayaranFormulirController::class, 'index'])->name('pembayaran-formulir');
        Route::get('/pembayaran-formulir/{pembayaran}', [PembayaranFormulirController::class, 'show'])->name('pembayaran-formulir.show');
        Route::post('/pembayaran-formulir/{pembayaran}/verifikasi', [PembayaranFormulirController::class, 'verifikasi'])->name('pembayaran-formulir.verifikasi');
        Route::post('/pembayaran-formulir/{pembayaran}/tolak', [PembayaranFormulirController::class, 'tolak'])->name('pembayaran-formulir.tolak');

        /* Pembayaran uang pangkal */
        Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran');
        Route::get('/pembayaran/tunai', [PembayaranController::class, 'tunai'])->name('pembayaran.tunai');
        Route::post('/pembayaran/tunai', [PembayaranController::class, 'simpanTunai'])->name('pembayaran.tunai.simpan');
        Route::get('/pembayaran/{pembayaran}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::post('/pembayaran/{pembayaran}/konfirmasi', [PembayaranController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
        Route::post('/pembayaran/{pembayaran}/tolak', [PembayaranController::class, 'tolak'])->name('pembayaran.tolak');

        /* Modul yang menyusul */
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
