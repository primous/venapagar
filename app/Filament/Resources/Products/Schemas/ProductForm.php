<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Enums\Universe;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informations générales')
                    ->columns(2)
                    ->schema([
                        Select::make('universe')
                            ->label('Univers')
                            ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()]))
                            ->required(),
                        Select::make('category_id')
                            ->label('Catégorie')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nom du produit')
                            ->required()
                            ->maxLength(200),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(220),
                        Select::make('badge_id')
                            ->label('Badge')
                            ->relationship('badge', 'name')
                            ->preload(),
                        TextInput::make('rank_order')
                            ->label('Position Top 10 (PS5)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),
                        Textarea::make('short_description')
                            ->label('Résumé court')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Description complète')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Tarifs et performance')
                    ->columns(3)
                    ->schema([
                        TextInput::make('base_price')
                            ->label('Prix de base (€)')
                            ->numeric()
                            ->step('0.01')
                            ->required(),
                        TextInput::make('compare_at_price')
                            ->label('Ancien prix (€)')
                            ->numeric()
                            ->step('0.01'),
                        TextInput::make('price_per_kg')
                            ->label('Prix au kg (€/kg)')
                            ->numeric()
                            ->step('0.0001'),
                        TextInput::make('cost_per_kwh')
                            ->label('Coût énergétique (€/kWh)')
                            ->numeric()
                            ->step('0.0001'),
                        TextInput::make('weight_kg')
                            ->label('Poids (kg)')
                            ->numeric()
                            ->step('0.01'),
                        TextInput::make('stock')
                            ->label('Stock de base')
                            ->numeric()
                            ->required()
                            ->default(25),
                        TextInput::make('low_stock_threshold')
                            ->label('Seuil stock faible')
                            ->numeric()
                            ->default(5),
                        Toggle::make('is_featured')
                            ->label('Mis en avant'),
                        Toggle::make('is_active')
                            ->label('Actif')
                            ->default(true),
                    ]),

                Section::make('Options (poids, volume, longueur)')
                    ->schema([
                        Repeater::make('options')
                            ->relationship()
                            ->columns(4)
                            ->schema([
                                TextInput::make('label')->label('Libellé')->required(),
                                TextInput::make('price')->label('Prix €')->numeric()->step('0.01')->required(),
                                TextInput::make('weight_kg')->label('Poids kg')->numeric()->step('0.01'),
                                TextInput::make('stock')->label('Stock')->numeric()->default(25)->required(),
                            ])
                            ->defaultItems(0),
                    ]),

                Section::make('Images')
                    ->schema([
                        Repeater::make('images')
                            ->relationship()
                            ->columns(3)
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Fichier')
                                    ->disk('public')
                                    ->directory('products')
                                    ->image()
                                    ->maxSize(3072)
                                    ->required(),
                                TextInput::make('alt')->label('Texte alternatif'),
                                Toggle::make('is_primary')->label('Principale'),
                            ])
                            ->defaultItems(0),
                    ]),
            ]);
    }
}
