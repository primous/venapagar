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
        if (app()->isLocale('fr')) {
            return match ($this) {
                self::Transfer => 'Virement bancaire',
                self::CashOnDelivery => 'Paiement à la livraison',
                self::Redsys => 'Redsys (Carte / Bizum)',
                self::Stripe => 'Stripe',
            };
        }

        return match ($this) {
            self::Transfer => 'Transferencia bancaria',
            self::CashOnDelivery => 'Contrareembolso',
            self::Redsys => 'Redsys (Tarjeta / Bizum)',
            self::Stripe => 'Stripe',
        };
    }
}
