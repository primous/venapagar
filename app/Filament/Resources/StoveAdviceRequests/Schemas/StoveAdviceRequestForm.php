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
            TextInput::make('name')->label('Cliente')->disabled(),
            TextInput::make('email')->label('Correo')->disabled(),
            TextInput::make('phone')->label('Teléfono')->disabled(),
            TextInput::make('surface_m2')->label('Superficie (m²)')->disabled(),
            TextInput::make('housing_type')->label('Tipo vivienda')->disabled(),
            TextInput::make('budget_eur')->label('Presupuesto (€)')->disabled(),
            Toggle::make('is_handled')->label('Atendido'),
            Textarea::make('notes')->label('Notas del cliente')->disabled()->columnSpanFull(),
        ]);
    }
}
