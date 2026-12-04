<?php

namespace App\Filament\Resources\Pages\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('title')->label('Título')->required(),
            TextInput::make('slug')->label('Slug URL')->required()->unique(ignoreRecord: true),
            TextInput::make('meta_description')->label('Meta descripción')->maxLength(320)->columnSpanFull(),
            Toggle::make('is_published')->label('Publicada')->default(true),
            Textarea::make('content')->label('Contenido')->rows(10)->required()->columnSpanFull(),
        ]);
    }
}
