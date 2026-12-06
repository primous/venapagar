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
            TextInput::make('name')->label('Nom de la règle')->required(),
            Select::make('universe')
                ->label('Univers')
                ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()]))
                ->default('ps5')
                ->required(),
            TextInput::make('min_items')->label('Minimum d’articles')->numeric()->default(3)->required(),
            TextInput::make('discount_percent')->label('Réduction (%)')->numeric()->step('0.01')->default(10)->required(),
            Toggle::make('requires_console')->label('Console requise')->default(true),
            Toggle::make('requires_controller')->label('Manette supplémentaire requise')->default(false),
            Toggle::make('is_active')->label('Active')->default(true),
        ]);
    }
}
