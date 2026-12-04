<?php

namespace App\Filament\Resources\Faqs\Schemas;

use App\Enums\Universe;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FaqForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('universe')
                ->label('Universo (vacío = ambos)')
                ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()])),
            TextInput::make('position')->label('Posición')->numeric()->default(0),
            Toggle::make('is_active')->label('Activa')->default(true),
            TextInput::make('question')->label('Pregunta')->required()->columnSpanFull(),
            Textarea::make('answer')->label('Respuesta')->rows(4)->required()->columnSpanFull(),
        ]);
    }
}
