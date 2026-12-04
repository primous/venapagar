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
        return match ($this) {
            self::Purchase => 'Entrada de stock',
            self::Sale => 'Venta',
            self::Adjustment => 'Ajuste manual',
            self::Return => 'Devolución',
        };
    }
}
