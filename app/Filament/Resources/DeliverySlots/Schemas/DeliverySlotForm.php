<?php

namespace App\Filament\Resources\DeliverySlots\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DeliverySlotForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            DatePicker::make('date')->label('Date')->required(),
            TextInput::make('start_time')->label('Heure de début (HH:MM)')->required(),
            TextInput::make('end_time')->label('Heure de fin (HH:MM)')->required(),
            TextInput::make('capacity')->label('Capacité maximale')->numeric()->minValue(1)->default(4)->required(),
            TextInput::make('booked_count')->label('Réservations actuelles')->numeric()->default(0)->required(),
            Toggle::make('is_active')->label('Actif')->default(true),
        ]);
    }
}
