<?php

namespace App\Enums;

/**
 * Status baku pendaftaran (AGENTS.md 9.4 / design.md 4).
 */
enum StatusPendaftaran: string
{
    case MenungguPembayaranFormulir = 'menunggu_pembayaran_formulir';
    case MenungguVerifikasi = 'menunggu_verifikasi';
    case PerluPerbaikan = 'perlu_perbaikan';
    case Diterima = 'diterima';
    case TidakDiterimaKuotaPenuh = 'tidak_diterima_kuota_penuh';

    public function label(): string
    {
        return match ($this) {
            self::MenungguPembayaranFormulir => 'Menunggu Pembayaran Formulir',
            self::MenungguVerifikasi => 'Menunggu Verifikasi',
            self::PerluPerbaikan => 'Perlu Perbaikan',
            self::Diterima => 'Diterima',
            self::TidakDiterimaKuotaPenuh => 'Tidak Diterima (Kuota Penuh)',
        };
    }

    /** Kelas badge sesuai design.md 4 (abu netral untuk kuota penuh, bukan merah). */
    public function badgeClass(): string
    {
        return match ($this) {
            self::MenungguPembayaranFormulir, self::MenungguVerifikasi => 'badge-warning',
            self::PerluPerbaikan => 'badge-warning',
            self::Diterima => 'badge-primary',
            self::TidakDiterimaKuotaPenuh => 'badge-neutral',
        };
    }

    public function ikon(): string
    {
        return match ($this) {
            self::MenungguPembayaranFormulir => 'wallet',
            self::MenungguVerifikasi, self::PerluPerbaikan => 'clock',
            self::Diterima => 'check-circle',
            self::TidakDiterimaKuotaPenuh => 'info',
        };
    }

    /** Penjelasan singkat untuk orang tua (design.md 13.7). */
    public function pesanOrtu(): string
    {
        return match ($this) {
            self::MenungguPembayaranFormulir => 'Silakan bayar biaya formulir untuk mulai mengisi pendaftaran.',
            self::MenungguVerifikasi => 'Data pendaftaran sedang diperiksa oleh sekolah.',
            self::PerluPerbaikan => 'Ada data yang perlu diperbaiki. Lihat catatan dari sekolah.',
            self::Diterima => 'Selamat, putra/putri Bapak/Ibu diterima. Langkah berikutnya: serahkan berkas fisik dan pilih pembayaran uang pangkal.',
            self::TidakDiterimaKuotaPenuh => 'Mohon maaf, kuota kelompok ini sudah penuh. Silakan hubungi sekolah untuk informasi lebih lanjut.',
        };
    }
}
