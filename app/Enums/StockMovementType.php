<?php

namespace App\Enums;

enum StockMovementType: string
{
    case Purchase = 'purchase';
    case Sale = 'sale';
    case Adjustment = 'adjustment';
    case Return = 'return';

    public function label(): string
    {
        if (app()->isLocale('fr')) {
            return match ($this) {
                self::Purchase => 'Entrée de stock',
                self::Sale => 'Vente',
                self::Adjustment => 'Ajustement manuel',
                self::Return => 'Retour',
            };
        }

        return match ($this) {
            self::Purchase => 'Entrada de stock',
            self::Sale => 'Venta',
            self::Adjustment => 'Ajuste manual',
            self::Return => 'Devolución',
        };
    }
}
