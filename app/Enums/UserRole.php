<?php

namespace App\Enums;

enum UserRole: string
{
    case Customer = 'customer';
    case Admin = 'admin';
    case Gestionnaire = 'gestionnaire';
    case Preparateur = 'preparateur';

    public function label(): string
    {
        return match ($this) {
            self::Customer => 'Cliente',
            self::Admin => 'Administrador',
            self::Gestionnaire => 'Gestor',
            self::Preparateur => 'Preparador',
        };
    }

    public function isStaff(): bool
    {
        return in_array($this, [self::Admin, self::Gestionnaire, self::Preparateur], true);
    }
}
