<?php

namespace App\Enums;

enum Universe: string
{
    case Lena = 'lena';
    case Ps5 = 'ps5';

    public function label(): string
    {
        if (app()->isLocale('fr')) {
            return match ($this) {
                self::Lena => 'Bois & Chaleur (Leña)',
                self::Ps5 => 'PlayStation 5',
            };
        }

        return match ($this) {
            self::Lena => 'Leña & Calor',
            self::Ps5 => 'PlayStation 5',
        };
    }
}
