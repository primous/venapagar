<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
    case Preparing = 'preparing';
    case Shipped = 'shipped';
    case Delivered = 'delivered';
    case Cancelled = 'cancelled';

    public function label(?string $locale = null): string
    {
        if (($locale ?? app()->getLocale()) === 'fr') {
            return match ($this) {
                self::Pending => 'En attente',
                self::Paid => 'Payé',
                self::Preparing => 'En préparation',
                self::Shipped => 'En livraison',
                self::Delivered => 'Livré',
                self::Cancelled => 'Annulé',
            };
        }

        return match ($this) {
            self::Pending => 'Pendiente',
            self::Paid => 'Pagado',
            self::Preparing => 'En preparación',
            self::Shipped => 'En reparto',
            self::Delivered => 'Entregado',
            self::Cancelled => 'Cancelado',
        };
    }
}
