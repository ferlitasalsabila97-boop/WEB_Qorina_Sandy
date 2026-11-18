<?php

namespace App\Enums;

enum StatusPembayaran: string
{
    case BelumBayar = 'belum_bayar';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case MenungguKonfirmasi = 'menunggu_konfirmasi';
    case Terverifikasi = 'terverifikasi';
    case CicilanBerjalan = 'cicilan_berjalan';
    case Lunas = 'lunas';
    case Ditolak = 'ditolak';

    public function label(): string
    {
        return match ($this) {
            self::BelumBayar => 'Belum Bayar',
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::MenungguKonfirmasi => 'Menunggu Konfirmasi Admin',
            self::Terverifikasi => 'Terverifikasi',
            self::CicilanBerjalan => 'Cicilan Berjalan',
            self::Lunas => 'Lunas',
            self::Ditolak => 'Ditolak',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::BelumBayar, self::MenungguVerifikasi, self::MenungguKonfirmasi => 'badge-warning',
            self::Terverifikasi, self::CicilanBerjalan, self::Lunas => 'badge-primary',
            self::Ditolak => 'badge-danger',
        };
    }

    public function ikon(): string
    {
        return match ($this) {
            self::BelumBayar => 'clock',
            self::MenungguVerifikasi, self::MenungguKonfirmasi => 'clock',
            self::Terverifikasi, self::Lunas => 'check-circle',
            self::CicilanBerjalan => 'coins',
            self::Ditolak => 'alert',
        };
    }
}
