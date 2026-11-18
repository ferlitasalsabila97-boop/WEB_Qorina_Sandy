<?php

namespace App\Enums;

enum JenisPembayaran: string
{
    case Formulir = 'formulir';
    case UangPangkal = 'uang_pangkal';

    public function label(): string
    {
        return match ($this) {
            self::Formulir => 'Biaya Formulir',
            self::UangPangkal => 'Uang Pangkal',
        };
    }
}
