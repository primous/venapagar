<?php

namespace App\Filament\Resources\WinterPlans\Schemas;

use App\Enums\SubscriptionStatus;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WinterPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Cliente')->required(),
            TextInput::make('email')->label('Correo')->email()->required(),
            TextInput::make('phone')->label('Teléfono')->required(),
            Select::make('product_id')->label('Producto')->relationship('product', 'name')->searchable()->preload(),
            TextInput::make('quantity')->label('Cantidad')->numeric()->minValue(1)->default(1)->required(),
            Select::make('status')
                ->label('Estado')
                ->options(collect(SubscriptionStatus::cases())->mapWithKeys(fn (SubscriptionStatus $s) => [$s->value => $s->label()]))
                ->required(),
            CheckboxList::make('delivery_months')
                ->label('Meses de entrega')
                ->options([
                    'octubre' => 'Octubre', 'noviembre' => 'Noviembre', 'diciembre' => 'Diciembre',
                    'enero' => 'Enero', 'febrero' => 'Febrero', 'marzo' => 'Marzo',
                ])
                ->columns(3)
                ->columnSpanFull(),
            Textarea::make('notes')->label('Notas')->columnSpanFull(),
        ]);
    }
}
