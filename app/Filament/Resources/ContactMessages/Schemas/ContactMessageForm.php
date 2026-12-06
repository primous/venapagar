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
            TextInput::make('name')->label('Nom')->disabled(),
            TextInput::make('email')->label('E-mail')->disabled(),
            TextInput::make('universe')->label('Sujet')->disabled(),
            Toggle::make('is_read')->label('Lu'),
            Textarea::make('message')->label('Message')->rows(5)->disabled()->columnSpanFull(),
        ]);
    }
}
