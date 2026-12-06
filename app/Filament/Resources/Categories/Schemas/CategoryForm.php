<?php

namespace App\Filament\Resources\Categories\Schemas;

use App\Enums\Universe;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('universe')
                    ->label('Univers')
                    ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()]))
                    ->required(),
                TextInput::make('name')
                    ->label('Nom')
                    ->required()
                    ->maxLength(120),
                TextInput::make('slug')
                    ->label('Slug')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(140),
                TextInput::make('icon')
                    ->label('Icône (flame, gamepad, zap, package...)')
                    ->maxLength(50),
                TextInput::make('position')
                    ->label('Position')
                    ->numeric()
                    ->default(0),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
                FileUpload::make('image')
                    ->label('Image')
                    ->disk('public')
                    ->directory('categories')
                    ->image()
                    ->maxSize(2048),
                Textarea::make('description')
                    ->label('Description')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
