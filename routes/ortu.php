<?php

use App\Http\Controllers\Ortu\AkunController;
use App\Http\Controllers\Ortu\BerandaSayaController;
use App\Http\Controllers\Ortu\DaftarUlangController;
use App\Http\Controllers\Ortu\PembayaranController;
use App\Http\Controllers\Ortu\PendaftaranController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:ortu'])->name('ortu.')->group(function () {
    Route::get('/beranda-saya', BerandaSayaController::class)->name('beranda');

    Route::prefix('pendaftaran')->name('pendaftaran')->group(function () {
        Route::get('/', [PendaftaranController::class, 'index']);
        Route::post('/mulai', [PendaftaranController::class, 'mulai'])->name('.mulai');
        Route::get('/bayar-formulir', [PendaftaranController::class, 'bayar'])->name('.bayar');
        Route::post('/bayar-formulir', [PendaftaranController::class, 'unggahBayar'])->name('.bayar.kirim');
        Route::get('/formulir', [PendaftaranController::class, 'formulir'])->name('.formulir');
        Route::post('/formulir/{langkah}', [PendaftaranController::class, 'simpanLangkah'])
            ->whereNumber('langkah')->name('.formulir.simpan');
        Route::post('/dokumen/{jenis}', [PendaftaranController::class, 'unggahDokumen'])->name('.dokumen');
        Route::get('/terkirim', [PendaftaranController::class, 'terkirim'])->name('.terkirim');
        Route::get('/status', [PendaftaranController::class, 'status'])->name('.status');
        Route::post('/kirim', [PendaftaranController::class, 'kirim'])->name('.kirim');
        Route::get('/uang-pangkal', [PendaftaranController::class, 'uangPangkal'])->name('.uang-pangkal');
        Route::post('/uang-pangkal/skema', [PendaftaranController::class, 'pilihSkema'])->name('.uang-pangkal.skema');
        Route::post('/uang-pangkal/bukti', [PendaftaranController::class, 'unggahBuktiUangPangkal'])->name('.uang-pangkal.bukti');
    });

    Route::get('/pembayaran', PembayaranController::class)->name('pembayaran');

    Route::get('/daftar-ulang', [DaftarUlangController::class, 'show'])->name('daftar-ulang');
    Route::post('/daftar-ulang', [DaftarUlangController::class, 'simpan'])->name('daftar-ulang.simpan');

    Route::get('/akun', [AkunController::class, 'edit'])->name('akun');
    Route::patch('/akun', [AkunController::class, 'update'])->name('akun.update');
    Route::put('/akun/kata-sandi', [AkunController::class, 'updatePassword'])->name('akun.kata-sandi');
});
