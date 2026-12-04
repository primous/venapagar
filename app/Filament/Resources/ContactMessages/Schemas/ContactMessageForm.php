<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Nombre')->disabled(),
            TextInput::make('email')->label('Correo')->disabled(),
            TextInput::make('universe')->label('Tema')->disabled(),
            Toggle::make('is_read')->label('Leído'),
            Textarea::make('message')->label('Mensaje')->rows(5)->disabled()->columnSpanFull(),
        ]);
    }
}
