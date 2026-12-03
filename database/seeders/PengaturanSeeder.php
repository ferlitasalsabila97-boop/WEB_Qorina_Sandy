<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            // pendaftaran
            ['kunci' => 'tahun_ajaran_aktif', 'nilai' => '2026/2027', 'grup' => 'pendaftaran'],
            ['kunci' => 'pendaftaran_dibuka', 'nilai' => '1', 'grup' => 'pendaftaran'],
            ['kunci' => 'tanggal_buka', 'nilai' => '2026-01-05', 'grup' => 'pendaftaran'],
            ['kunci' => 'tanggal_tutup', 'nilai' => '2026-07-31', 'grup' => 'pendaftaran'],
            ['kunci' => 'ambang_kuota_menipis', 'nilai' => '5', 'grup' => 'pendaftaran'],

            // biaya & pembayaran
            ['kunci' => 'biaya_formulir', 'nilai' => '20000', 'grup' => 'biaya'],
            ['kunci' => 'biaya_uang_pangkal', 'nilai' => '2685000', 'grup' => 'biaya'],
            ['kunci' => 'maks_cicilan', 'nilai' => '6', 'grup' => 'biaya'],

            // rekening
            ['kunci' => 'rekening_bank', 'nilai' => 'Bank Kaltimtara', 'grup' => 'rekening'],
            ['kunci' => 'rekening_nomor', 'nilai' => '1234567890', 'grup' => 'rekening'],
            ['kunci' => 'rekening_nama', 'nilai' => 'Yayasan Qorina Al-Jihad', 'grup' => 'rekening'],

            // kontak
            ['kunci' => 'alamat', 'nilai' => 'Jl. Contoh No. 1, Samarinda, Kalimantan Timur', 'grup' => 'kontak'],
            ['kunci' => 'telepon', 'nilai' => '0541-000000', 'grup' => 'kontak'],
            ['kunci' => 'email', 'nilai' => 'info@qorina-aljihad.sch.id', 'grup' => 'kontak'],
            ['kunci' => 'nomor_whatsapp', 'nilai' => '6281200000000', 'grup' => 'kontak'],
            ['kunci' => 'jam_layanan', 'nilai' => 'Senin–Jumat, 08.00–13.00 WITA', 'grup' => 'kontak'],
            ['kunci' => 'peta_embed', 'nilai' => '', 'grup' => 'kontak'],

            // angket
            ['kunci' => 'angket_aktif', 'nilai' => '1', 'grup' => 'angket'],
        ];

        foreach ($data as $row) {
            Pengaturan::updateOrCreate(['kunci' => $row['kunci']], $row);
        }

        Pengaturan::lupakanCache();
    }
}
