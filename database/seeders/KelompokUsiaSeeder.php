<?php

namespace Database\Seeders;

use App\Models\KelompokUsia;
use Illuminate\Database\Seeder;

class KelompokUsiaSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'KB', 'rentang_usia' => '2–4 tahun', 'naungan' => 'Dinas Pendidikan', 'kuota' => 20, 'ambang_menipis' => 5, 'urutan' => 1],
            ['nama' => 'RA A', 'rentang_usia' => '4–5 tahun', 'naungan' => 'Kementerian Agama', 'kuota' => 25, 'ambang_menipis' => 5, 'urutan' => 2],
            ['nama' => 'RA B', 'rentang_usia' => '5–6 tahun', 'naungan' => 'Kementerian Agama', 'kuota' => 25, 'ambang_menipis' => 5, 'urutan' => 3],
        ];

        foreach ($data as $row) {
            KelompokUsia::updateOrCreate(['nama' => $row['nama']], $row);
        }
    }
}
