<?php

namespace App\Filament\Resources\PackRules\Schemas;

use App\Enums\Universe;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PackRuleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nombre de regla')->required(),
            Select::make('universe')
                ->label('Universo')
                ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()]))
                ->default('ps5')
                ->required(),
            TextInput::make('min_items')->label('Mínimo de artículos')->numeric()->default(3)->required(),
            TextInput::make('discount_percent')->label('Descuento (%)')->numeric()->step('0.01')->default(10)->required(),
            Toggle::make('requires_console')->label('Requiere consola')->default(true),
            Toggle::make('requires_controller')->label('Requiere mando adicional')->default(false),
            Toggle::make('is_active')->label('Activa')->default(true),
        ]);
    }
}
