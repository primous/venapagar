<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case Pending = 'pending';
    case Review = 'review';
    case Paid = 'paid';
    case Failed = 'failed';
    case Refunded = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Pendiente',
            self::Review => 'Por verificar',
            self::Paid => 'Pagado',
            self::Failed => 'Fallido',
            self::Refunded => 'Reembolsado',
        };
    }
}
