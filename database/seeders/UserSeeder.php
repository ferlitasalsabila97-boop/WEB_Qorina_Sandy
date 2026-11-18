<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\OrangTua;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@qorina.test'],
            [
                'nama' => 'Kepala Sekolah Al-Jihad',
                'no_whatsapp' => '6281200000001',
                'password' => 'password',
                'role' => Role::Admin,
                'jabatan_label' => 'Kepala Sekolah',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'staf@qorina.test'],
            [
                'nama' => 'Staf Tata Usaha',
                'no_whatsapp' => '6281200000002',
                'password' => 'password',
                'role' => Role::Admin,
                'jabatan_label' => 'Staf',
                'is_active' => true,
            ]
        );

        $user = User::updateOrCreate(
            ['email' => 'ortu@qorina.test'],
            [
                'nama' => 'Ibu Siti Aminah',
                'no_whatsapp' => '6281200000003',
                'password' => 'password',
                'role' => Role::Ortu,
                'is_active' => true,
            ]
        );

        $ortu = OrangTua::updateOrCreate(
            ['id_user' => $user->id_user],
            [
                'nama_ayah' => 'Bapak Ahmad Fauzi',
                'nama_ibu' => 'Ibu Siti Aminah',
                'pekerjaan' => 'Karyawan Swasta',
                'alamat' => 'Jl. Contoh No. 10, Samarinda',
                'telp' => '6281200000003',
            ]
        );

        Siswa::updateOrCreate(
            ['id_ortu' => $ortu->id_ortu, 'nama' => 'Ahmad Munajja'],
            [
                'nama_panggilan' => 'Ajja',
                'tempat_lahir' => 'Samarinda',
                'tanggal_lahir' => '2022-05-10',
                'jenis_kelamin' => 'L',
                'alamat' => 'Jl. Contoh No. 10, Samarinda',
                'kebutuhan_khusus' => false,
                'data_tambahan' => [
                    'agama' => 'Islam',
                    'golongan_darah' => 'O',
                    'tinggal_bersama' => 'Ayah dan Ibu',
                ],
            ]
        );

        $this->command?->info('Akun demo: admin@qorina.test / staf@qorina.test / ortu@qorina.test — kata sandi: password');
    }
}
