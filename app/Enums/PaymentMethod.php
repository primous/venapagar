<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case Transfer = 'transfer';
    case CashOnDelivery = 'cash_on_delivery';
    case Redsys = 'redsys';
    case Stripe = 'stripe';

    public function label(): string
    {
        return match ($this) {
            self::Transfer => 'Transferencia bancaria',
            self::CashOnDelivery => 'Contrareembolso',
            self::Redsys => 'Redsys (Tarjeta / Bizum)',
            self::Stripe => 'Stripe',
        };
    }
}
