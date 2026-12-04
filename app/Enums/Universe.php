<?php

namespace App\Enums;

enum Universe: string
{
    case Lena = 'lena';
    case Ps5 = 'ps5';

    public function label(): string
    {
        return match ($this) {
            self::Lena => 'Leña & Calor',
            self::Ps5 => 'PlayStation 5',
        };
    }
}
