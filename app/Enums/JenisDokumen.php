<?php

namespace App\Enums;

enum JenisDokumen: string
{
    case AktaKelahiran = 'akta_kelahiran';
    case KartuKeluarga = 'kartu_keluarga';
    case KtpOrangTua = 'ktp_orang_tua';
    case PasFoto = 'pas_foto';

    public function label(): string
    {
        return match ($this) {
            self::AktaKelahiran => 'Akta Kelahiran',
            self::KartuKeluarga => 'Kartu Keluarga (KK)',
            self::KtpOrangTua => 'KTP Orang Tua/Wali',
            self::PasFoto => 'Pas Foto Siswa 3x4',
        };
    }

    /** @return array<int, self> */
    public static function semua(): array
    {
        return [self::AktaKelahiran, self::KartuKeluarga, self::KtpOrangTua, self::PasFoto];
    }
}
