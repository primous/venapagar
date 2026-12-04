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
                Section::make('Información general')
                    ->columns(2)
                    ->schema([
                        Select::make('universe')
                            ->label('Universo')
                            ->options(collect(Universe::cases())->mapWithKeys(fn (Universe $u) => [$u->value => $u->label()]))
                            ->required(),
                        Select::make('category_id')
                            ->label('Categoría')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nombre del producto')
                            ->required()
                            ->maxLength(200),
                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(220),
                        Select::make('badge_id')
                            ->label('Insignia / Badge')
                            ->relationship('badge', 'name')
                            ->preload(),
                        TextInput::make('rank_order')
                            ->label('Posición Top 10 (PS5)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10),
                        Textarea::make('short_description')
                            ->label('Resumen breve')
                            ->rows(2)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Descripción completa')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Precios y rendimiento')
                    ->columns(3)
                    ->schema([
                        TextInput::make('base_price')
                            ->label('Precio base (€)')
                            ->numeric()
                            ->step('0.01')
                            ->required(),
                        TextInput::make('compare_at_price')
                            ->label('Precio anterior (€)')
                            ->numeric()
                            ->step('0.01'),
                        TextInput::make('price_per_kg')
                            ->label('Precio por kg (€/kg)')
                            ->numeric()
                            ->step('0.0001'),
                        TextInput::make('cost_per_kwh')
                            ->label('Coste energético (€/kWh)')
                            ->numeric()
                            ->step('0.0001'),
                        TextInput::make('weight_kg')
                            ->label('Peso (kg)')
                            ->numeric()
                            ->step('0.01'),
                        TextInput::make('stock')
                            ->label('Stock base')
                            ->numeric()
                            ->required()
                            ->default(25),
                        TextInput::make('low_stock_threshold')
                            ->label('Umbral últimas unidades')
                            ->numeric()
                            ->default(5),
                        Toggle::make('is_featured')
                            ->label('Destacado'),
                        Toggle::make('is_active')
                            ->label('Activo')
                            ->default(true),
                    ]),

                Section::make('Opciones (peso, volumen, longitud)')
                    ->schema([
                        Repeater::make('options')
                            ->relationship()
                            ->columns(4)
                            ->schema([
                                TextInput::make('label')->label('Etiqueta')->required(),
                                TextInput::make('price')->label('Precio €')->numeric()->step('0.01')->required(),
                                TextInput::make('weight_kg')->label('Peso kg')->numeric()->step('0.01'),
                                TextInput::make('stock')->label('Stock')->numeric()->default(25)->required(),
                            ])
                            ->defaultItems(0),
                    ]),

                Section::make('Imágenes')
                    ->schema([
                        Repeater::make('images')
                            ->relationship()
                            ->columns(3)
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Archivo')
                                    ->disk('public')
                                    ->directory('products')
                                    ->image()
                                    ->maxSize(3072)
                                    ->required(),
                                TextInput::make('alt')->label('Texto alt'),
                                Toggle::make('is_primary')->label('Principal'),
                            ])
                            ->defaultItems(0),
                    ]),
            ]);
    }
}
