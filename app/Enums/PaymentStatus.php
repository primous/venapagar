<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Review = 'review';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(?string $locale = null): string
    {
        if (($locale ?? app()->getLocale()) === 'fr') {
            return match ($this) {
                self::Pending => 'En attente',
                self::Review => 'À vérifier',
                self::Paid => 'Payé',
                self::Failed => 'Échoué',
                self::Refunded => 'Remboursé',
            };
        }

        return match ($this) {
            self::Pending => 'Pendiente',
            self::Review => 'Por verificar',
            self::Paid => 'Pagado',
            self::Failed => 'Fallido',
            self::Refunded => 'Reembolsado',
        };
    }
}
