<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\AnalisisController;
use App\Http\Controllers\Admin\DaftarUlangController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\PembayaranFormulirController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProfilController;
use App\Http\Controllers\Admin\RekapitulasiController;
use App\Http\Controllers\Admin\SiswaController;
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

        /* Data siswa */
        Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa');
        Route::get('/siswa/{siswa}', [SiswaController::class, 'show'])->name('siswa.show');
        Route::put('/siswa/{siswa}', [SiswaController::class, 'update'])->name('siswa.update');

        /* Daftar ulang */
        Route::get('/daftar-ulang', [DaftarUlangController::class, 'index'])->name('daftar-ulang');
        Route::post('/daftar-ulang/{pendaftaran}/verifikasi', [DaftarUlangController::class, 'verifikasi'])->name('daftar-ulang.verifikasi');

        /* Kegiatan dan galeri */
        Route::get('/kegiatan', [KegiatanController::class, 'index'])->name('kegiatan');
        Route::get('/kegiatan/buat', [KegiatanController::class, 'create'])->name('kegiatan.create');
        Route::post('/kegiatan', [KegiatanController::class, 'store'])->name('kegiatan.store');
        Route::get('/kegiatan/{kegiatan}/edit', [KegiatanController::class, 'edit'])->name('kegiatan.edit');
        Route::put('/kegiatan/{kegiatan}', [KegiatanController::class, 'update'])->name('kegiatan.update');
        Route::delete('/kegiatan/{kegiatan}', [KegiatanController::class, 'destroy'])->name('kegiatan.destroy');
        Route::delete('/kegiatan/media/{media}', [KegiatanController::class, 'hapusMedia'])->name('kegiatan.media.destroy');

        /* Konten website (CMS) */
        Route::get('/konten', [KontenController::class, 'index'])->name('konten');
        Route::post('/konten/teks', [KontenController::class, 'simpanTeks'])->name('konten.simpan-teks');
        Route::post('/konten/guru', [KontenController::class, 'simpanGuru'])->name('konten.guru.store');
        Route::delete('/konten/guru/{guru}', [KontenController::class, 'hapusGuru'])->name('konten.guru.destroy');
        Route::post('/konten/faq', [KontenController::class, 'simpanFaq'])->name('konten.faq.store');
        Route::delete('/konten/faq/{faq}', [KontenController::class, 'hapusFaq'])->name('konten.faq.destroy');
        Route::post('/konten/pengumuman', [KontenController::class, 'simpanPengumuman'])->name('konten.pengumuman.store');
        Route::delete('/konten/pengumuman/{pengumuman}', [KontenController::class, 'hapusPengumuman'])->name('konten.pengumuman.destroy');

        /* Pengaturan */
        Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
        Route::post('/pengaturan', [PengaturanController::class, 'simpan'])->name('pengaturan.simpan');

        /* Analisis data (SM) */
        Route::get('/analisis', [AnalisisController::class, 'index'])->name('analisis');
        Route::post('/analisis/impor', [AnalisisController::class, 'impor'])->name('analisis.impor');

        /* Rekapitulasi dan ekspor */
        Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])->name('rekapitulasi');
        Route::get('/rekapitulasi/ekspor', [RekapitulasiController::class, 'ekspor'])->name('rekapitulasi.ekspor');

        /* Profil dan akun admin */
        Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
        Route::patch('/profil', [ProfilController::class, 'update'])->name('profil.update');
        Route::put('/profil/kata-sandi', [ProfilController::class, 'updatePassword'])->name('profil.password');

        Route::get('/akun', [AkunController::class, 'index'])->name('akun');
        Route::post('/akun', [AkunController::class, 'store'])->name('akun.store');
        Route::post('/akun/{user}/toggle', [AkunController::class, 'toggle'])->name('akun.toggle');
        Route::post('/akun/{user}/reset-password', [AkunController::class, 'resetPassword'])->name('akun.reset-password');
    });
