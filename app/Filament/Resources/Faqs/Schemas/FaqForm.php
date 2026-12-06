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
                ->label('Univers (vide = les deux)')
                ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()])),
            TextInput::make('position')->label('Position')->numeric()->default(0),
            Toggle::make('is_active')->label('Active')->default(true),
            TextInput::make('question')->label('Question')->required()->columnSpanFull(),
            Textarea::make('answer')->label('Réponse')->rows(4)->required()->columnSpanFull(),
        ]);
    }
}
