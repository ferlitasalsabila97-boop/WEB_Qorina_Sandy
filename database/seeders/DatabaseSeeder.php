<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            PengaturanSeeder::class,
            KelompokUsiaSeeder::class,
            UserSeeder::class,
            KontenSeeder::class,
            KontenPendukungSeeder::class,
            KegiatanSeeder::class,
        ]);
    }
}
