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
            ['slug' => 'profil_naungan_disdik', 'judul' => 'Naungan Dinas Pendidikan', 'isi' => 'Kelompok Bermain (KB) berada di bawah pembinaan dan pengawasan Dinas Pendidikan sesuai ketentuan penyelenggaraan Pendidikan Anak Usia Dini (PAUD). Pembinaan mencakup aspek penyelenggaraan layanan, kurikulum, pendidik dan tenaga kependidikan, serta sarana dan prasarana pembelajaran.'],
            ['slug' => 'profil_naungan_kemenag', 'judul' => 'Naungan Kementerian Agama', 'isi' => 'Raudhatul Athfal (RA) A dan RA B berada di bawah pembinaan dan pengawasan Kementerian Agama Republik Indonesia. Pembinaan meliputi penyelenggaraan pendidikan RA, penerapan kurikulum, serta pembentukan karakter dan nilai-nilai keagamaan pada anak usia dini.'],

            ['slug' => 'program_kb', 'judul' => 'Program KB', 'isi' => 'Kelompok Bermain untuk usia 2–4 tahun. [Deskripsi program dari sekolah]'],
            ['slug' => 'program_ra_a', 'judul' => 'Program RA A', 'isi' => 'Raudhatul Athfal A untuk usia 4–5 tahun. [Deskripsi program dari sekolah]'],
            ['slug' => 'program_ra_b', 'judul' => 'Program RA B', 'isi' => 'Raudhatul Athfal B untuk usia 5–6 tahun. [Deskripsi program dari sekolah]'],
            ['slug' => 'program_kurikulum', 'judul' => 'Kurikulum', 'isi' => '[Keterangan kurikulum dari sekolah]'],
            ['slug' => 'program_jadwal', 'judul' => 'Jadwal Harian', 'isi' => "[07.30] Penyambutan anak\n[08.00] Pembukaan dan doa\n[08.30] Kegiatan belajar\n[10.00] Istirahat dan bermain\n[11.00] Penutup]"],

            ['slug' => 'info_persyaratan', 'judul' => 'Persyaratan Pendaftaran', 'isi' => "Mengisi formulir pendaftaran online\nMengunggah Akta Kelahiran, Kartu Keluarga, KTP Orang Tua/Wali, dan Pas Foto 3x4\nMenyerahkan berkas fisik ke sekolah"],
            ['slug' => 'info_berkas_fisik', 'judul' => 'Berkas Fisik', 'isi' => "Fotokopi Akta Kelahiran [2 lembar]\nFotokopi Kartu Keluarga [2 lembar]\nFotokopi KTP Orang Tua/Wali [2 lembar]\nPas Foto 3x4 [3 lembar]"],
            ['slug' => 'info_rincian_uang_pangkal', 'judul' => 'Rincian Biaya Pendaftaran / Uang Pangkal', 'isi' => "Perlengkapan Sekolah = 400000\nPemeriksaan Kesehatan = 20000\nPsikologi 1 kali = 110000\nAsuransi Kecelakaan 1 Tahun = 55000\nOut Bound / Kunjungan = 300000\nBaju Seragam 3 Pasang = 660000\nSPP 1 Bulan = 110000\nKonsumsi 1 Bulan = 30000\nUang Jariyah = 1000000"],
            ['slug' => 'info_alur', 'judul' => 'Alur Pendaftaran', 'isi' => "Bayar Biaya Formulir\nIsi Formulir dan Dokumen\nStatus dan Verifikasi\nUang Pangkal"],

            ['slug' => 'kontak_ringkas', 'judul' => 'Kontak', 'isi' => '[Alamat lengkap yayasan]'],
            ['slug' => 'pengumuman_beranda', 'judul' => 'Pengumuman', 'isi' => ''],
        ];

        foreach ($data as $row) {
            Konten::updateOrCreate(['slug' => $row['slug']], $row);
        }
    }
}
