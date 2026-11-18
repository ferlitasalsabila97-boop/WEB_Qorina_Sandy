<?php

namespace Database\Seeders;

use App\Models\Konten;
use Illuminate\Database\Seeder;

class KontenSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['slug' => 'beranda_hero_judul', 'judul' => 'Judul Beranda', 'isi' => 'Tumbuh Kembang Ceria Bersama Qorina KB/RA Al-Jihad'],
            ['slug' => 'beranda_hero_subjudul', 'judul' => 'Subjudul Beranda', 'isi' => 'Lembaga pendidikan anak usia dini di Samarinda yang mendampingi anak belajar, bermain, dan tumbuh dengan akhlak yang baik.'],
            ['slug' => 'beranda_akreditasi', 'judul' => 'Label Akreditasi', 'isi' => 'KB & RA · [status akreditasi]'],
            ['slug' => 'sambutan_kepala_sekolah', 'judul' => 'Sambutan Kepala Sekolah', 'isi' => 'Assalamualaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Yayasan Qorina KB/RA Al-Jihad. Kami berkomitmen mendampingi putra-putri Bapak/Ibu untuk tumbuh ceria, mandiri, dan berakhlak mulia. [Teks sambutan dari sekolah]'],

            ['slug' => 'profil_sejarah', 'judul' => 'Sejarah Yayasan', 'isi' => '[Sejarah singkat yayasan dari sekolah]'],
            ['slug' => 'profil_visi', 'judul' => 'Visi', 'isi' => '[Visi yayasan dari sekolah]'],
            ['slug' => 'profil_misi', 'judul' => 'Misi', 'isi' => "[Misi 1]\n[Misi 2]\n[Misi 3]"],
            ['slug' => 'profil_legalitas', 'judul' => 'Legalitas dan Naungan', 'isi' => 'KB berada di bawah Dinas Pendidikan, RA A dan RA B berada di bawah Kementerian Agama. [Keterangan legalitas dari sekolah]'],

            ['slug' => 'program_kb', 'judul' => 'Program KB', 'isi' => 'Kelompok Bermain untuk usia 2–4 tahun. [Deskripsi program dari sekolah]'],
            ['slug' => 'program_ra_a', 'judul' => 'Program RA A', 'isi' => 'Raudhatul Athfal A untuk usia 4–5 tahun. [Deskripsi program dari sekolah]'],
            ['slug' => 'program_ra_b', 'judul' => 'Program RA B', 'isi' => 'Raudhatul Athfal B untuk usia 5–6 tahun. [Deskripsi program dari sekolah]'],
            ['slug' => 'program_kurikulum', 'judul' => 'Kurikulum', 'isi' => '[Keterangan kurikulum dari sekolah]'],
            ['slug' => 'program_jadwal', 'judul' => 'Jadwal Harian', 'isi' => "[07.30] Penyambutan anak\n[08.00] Pembukaan dan doa\n[08.30] Kegiatan belajar\n[10.00] Istirahat dan bermain\n[11.00] Penutup]"],

            ['slug' => 'info_persyaratan', 'judul' => 'Persyaratan Pendaftaran', 'isi' => "Mengisi formulir pendaftaran online\nMengunggah Akta Kelahiran, Kartu Keluarga, KTP Orang Tua/Wali, dan Pas Foto 3x4\nMenyerahkan berkas fisik ke sekolah"],
            ['slug' => 'info_berkas_fisik', 'judul' => 'Berkas Fisik', 'isi' => "Fotokopi Akta Kelahiran [2 lembar]\nFotokopi Kartu Keluarga [2 lembar]\nFotokopi KTP Orang Tua/Wali [2 lembar]\nPas Foto 3x4 [3 lembar]"],
            ['slug' => 'info_alur', 'judul' => 'Alur Pendaftaran', 'isi' => "Bayar Biaya Formulir\nIsi Formulir dan Dokumen\nStatus dan Verifikasi\nUang Pangkal"],

            ['slug' => 'kontak_ringkas', 'judul' => 'Kontak', 'isi' => '[Alamat lengkap yayasan]'],
            ['slug' => 'pengumuman_beranda', 'judul' => 'Pengumuman', 'isi' => ''],
        ];

        foreach ($data as $row) {
            Konten::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
