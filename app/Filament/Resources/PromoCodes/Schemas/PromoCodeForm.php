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
            TextInput::make('code')->label('Code')->required()->unique(ignoreRecord: true),
            Select::make('universe')
                ->label('Univers (optionnel)')
                ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()])),
            Select::make('discount_type')
                ->label('Type')
                ->options(['percent' => 'Pourcentage (%)', 'fixed' => 'Montant fixe (€)'])
                ->required(),
            TextInput::make('discount_value')->label('Valeur')->numeric()->step('0.01')->required(),
            TextInput::make('min_order_amount')->label('Commande min. (€)')->numeric()->step('0.01'),
            TextInput::make('max_uses')->label('Utilisations max.')->numeric(),
            DateTimePicker::make('starts_at')->label('Valide à partir du'),
            DateTimePicker::make('ends_at')->label('Valide jusqu’au'),
            Toggle::make('is_active')->label('Actif')->default(true),
        ]);
    }
}
