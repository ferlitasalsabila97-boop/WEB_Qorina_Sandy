<?php

namespace App\Enums;

enum Role: string
{
    case Admin = 'admin';
    case Ortu = 'ortu';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Ortu => 'Orang Tua/Wali',
        };
    }
}
