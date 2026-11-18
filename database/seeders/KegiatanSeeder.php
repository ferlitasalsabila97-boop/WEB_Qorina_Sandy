<?php

namespace Database\Seeders;

use App\Models\Kegiatan;
use App\Models\User;
use Illuminate\Database\Seeder;

class KegiatanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@qorina.test')->first();

        $data = [
            ['judul' => 'Menggambar Bersama', 'tanggal' => now()->subDays(6)->toDateString(), 'kategori' => 'Seni', 'deskripsi' => 'Anak-anak belajar mengenal warna dan bentuk melalui kegiatan menggambar bersama.'],
            ['judul' => 'Bermain di Halaman', 'tanggal' => now()->subDays(13)->toDateString(), 'kategori' => 'Bermain', 'deskripsi' => 'Kegiatan motorik kasar di halaman sekolah.'],
            ['judul' => 'Belajar Mengenal Huruf', 'tanggal' => now()->subDays(20)->toDateString(), 'kategori' => 'Belajar', 'deskripsi' => 'Pengenalan huruf dengan kartu bergambar.'],
        ];

        foreach ($data as $row) {
            Kegiatan::updateOrCreate(
                ['judul' => $row['judul']],
                $row + ['id_admin' => $admin?->id_user]
            );
        }
    }
}
