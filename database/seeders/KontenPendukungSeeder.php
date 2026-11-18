<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Guru;
use App\Models\Pengumuman;
use Illuminate\Database\Seeder;

class KontenPendukungSeeder extends Seeder
{
    public function run(): void
    {
        $guru = [
            ['nama' => '[Nama Guru 1]', 'jabatan' => 'Kepala Sekolah', 'urutan' => 1],
            ['nama' => '[Nama Guru 2]', 'jabatan' => 'Guru KB', 'urutan' => 2],
            ['nama' => '[Nama Guru 3]', 'jabatan' => 'Guru RA A', 'urutan' => 3],
            ['nama' => '[Nama Guru 4]', 'jabatan' => 'Guru RA B', 'urutan' => 4],
        ];

        foreach ($guru as $row) {
            Guru::updateOrCreate(['nama' => $row['nama']], $row + ['tampil' => true]);
        }

        $faq = [
            ['kategori' => 'Pendaftaran', 'pertanyaan' => 'Berkas fisik apa yang harus diserahkan ke sekolah?', 'jawaban' => "Fotokopi Akta Kelahiran, Kartu Keluarga, KTP Orang Tua/Wali, dan Pas Foto 3x4. Jumlah lembar mengikuti ketentuan sekolah."],
            ['kategori' => 'Pembayaran', 'pertanyaan' => 'Bagaimana cara membayar biaya formulir?', 'jawaban' => 'Biaya formulir dibayar melalui transfer ke rekening sekolah, lalu unggah bukti pembayaran di menu Pendaftaran.'],
            ['kategori' => 'Pendaftaran', 'pertanyaan' => 'Berapa lama proses verifikasi?', 'jawaban' => 'Perkiraan sampai 24 jam pada hari kerja. [Belum final]'],
            ['kategori' => 'Pembayaran', 'pertanyaan' => 'Apakah biaya formulir dapat dikembalikan?', 'jawaban' => 'Biaya formulir tidak dapat dikembalikan, termasuk bila kuota kelompok sudah penuh.'],
            ['kategori' => 'Setelah Diterima', 'pertanyaan' => 'Bagaimana cara membayar uang pangkal?', 'jawaban' => 'Uang pangkal dapat dibayar lunas atau dicicil maksimal 6 bulan. Pembayaran transfer diunggah buktinya, pembayaran tunai dicatat oleh guru jaga.'],
            ['kategori' => 'Pembayaran', 'pertanyaan' => 'Bagaimana jika bukti pembayaran ditolak?', 'jawaban' => 'Admin akan menyertakan catatan alasan. Silakan unggah ulang bukti pembayaran yang sesuai.'],
        ];

        foreach ($faq as $i => $row) {
            Faq::updateOrCreate(
                ['pertanyaan' => $row['pertanyaan']],
                $row + ['urutan' => $i + 1, 'tampil' => true]
            );
        }

        Pengumuman::updateOrCreate(
            ['judul' => 'Pendaftaran tahun ajaran 2026/2027 dibuka'],
            [
                'isi' => 'Silakan lengkapi pendaftaran putra-putri Bapak/Ibu melalui menu Pendaftaran.',
                'mulai' => now()->toDateString(),
                'selesai' => null,
                'aktif' => true,
            ]
        );
    }
}
