<?php

namespace App\Filament\Resources\PromoCodes\Schemas;

use App\Enums\Universe;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PromoCodeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->label('Código')->required()->unique(ignoreRecord: true),
            Select::make('universe')
                ->label('Universo (opcional)')
                ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()])),
            Select::make('discount_type')
                ->label('Tipo')
                ->options(['percent' => 'Porcentaje (%)', 'fixed' => 'Importe fijo (€)'])
                ->required(),
            TextInput::make('discount_value')->label('Valor')->numeric()->step('0.01')->required(),
            TextInput::make('min_order_amount')->label('Pedido mínimo (€)')->numeric()->step('0.01'),
            TextInput::make('max_uses')->label('Usos máximos')->numeric(),
            DateTimePicker::make('starts_at')->label('Válido desde'),
            DateTimePicker::make('ends_at')->label('Válido hasta'),
            Toggle::make('is_active')->label('Activo')->default(true),
        ]);
    }
}
