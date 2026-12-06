<?php

namespace App\Filament\Resources\StoveAdviceRequests\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class StoveAdviceRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Client')->disabled(),
            TextInput::make('email')->label('E-mail')->disabled(),
            TextInput::make('phone')->label('Téléphone')->disabled(),
            TextInput::make('surface_m2')->label('Surface (m²)')->disabled(),
            TextInput::make('housing_type')->label('Type de logement')->disabled(),
            TextInput::make('budget_eur')->label('Budget (€)')->disabled(),
            Toggle::make('is_handled')->label('Traité'),
            Textarea::make('notes')->label('Notes du client')->disabled()->columnSpanFull(),
        ]);
    }
}
