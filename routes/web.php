<?php

use App\Http\Controllers\BerkasController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman publik
|--------------------------------------------------------------------------
*/

Route::get('/', [PublikController::class, 'beranda'])->name('beranda');
Route::get('/profil', [PublikController::class, 'profil'])->name('profil');
Route::get('/program', [PublikController::class, 'program'])->name('program');
Route::get('/galeri', [PublikController::class, 'galeri'])->name('galeri');
Route::get('/galeri/{kegiatan}', [PublikController::class, 'galeriDetail'])->name('galeri.detail');
Route::get('/info-pendaftaran', [PublikController::class, 'infoPendaftaran'])->name('info-pendaftaran');
Route::get('/kontak', [PublikController::class, 'kontak'])->name('kontak');
Route::get('/faq', [PublikController::class, 'faq'])->name('faq');

/*
|--------------------------------------------------------------------------
| Pengalihan setelah masuk
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('ortu.beranda');
    })->name('dashboard');

    /* Berkas privat: hanya admin dan pemilik berkas. */
    Route::get('/berkas/dokumen/{dokumen}', [BerkasController::class, 'dokumen'])->name('berkas.dokumen');
    Route::get('/berkas/bukti-bayar/{pembayaran}', [BerkasController::class, 'buktiBayar'])->name('berkas.bukti');
});

require __DIR__.'/auth.php';
require __DIR__.'/ortu.php';
require __DIR__.'/admin.php';
