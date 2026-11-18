<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Halaman sementara untuk modul yang belum dibangun.
 * Diganti controller sebenarnya saat modul dikerjakan.
 */
class SegeraController extends Controller
{
    public function __invoke(Request $request): View
    {
        $judul = [
            'admin.pendaftaran' => 'Daftar Pendaftaran',
            'admin.pembayaran-formulir' => 'Verifikasi Pembayaran Formulir',
            'admin.belum-melengkapi' => 'Belum Melengkapi Formulir',
            'admin.pembayaran' => 'Pembayaran Uang Pangkal',
            'admin.pembayaran.tunai' => 'Catat Pembayaran Tunai',
            'admin.siswa' => 'Data Siswa',
            'admin.daftar-ulang' => 'Daftar Ulang',
            'admin.kegiatan' => 'Kegiatan dan Galeri',
            'admin.konten' => 'Konten Website',
            'admin.pengaturan' => 'Pengaturan',
            'admin.analisis' => 'Analisis Data',
            'admin.rekapitulasi' => 'Rekapitulasi dan Ekspor',
            'admin.akun' => 'Akun Admin',
            'admin.profil' => 'Profil Saya',
        ][$request->route()->getName()] ?? 'Halaman Admin';

        return view('admin.segera', compact('judul'));
    }
}
