<?php

namespace App\Enums;

enum SubscriptionStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Paused = 'paused';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        if (app()->isLocale('fr')) {
            return match ($this) {
                self::Pending => 'En attente',
                self::Active => 'Actif',
                self::Paused => 'En pause',
                self::Cancelled => 'Annulé',
            };
        }

        return match ($this) {
            self::Pending => 'Pendiente',
            self::Active => 'Activo',
            self::Paused => 'Pausado',
            self::Cancelled => 'Cancelado',
        };
    }
}
