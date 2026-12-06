<?php

namespace App\Filament\Resources\WinterPlans\Schemas;

use App\Enums\SubscriptionStatus;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class WinterPlanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('name')->label('Client')->required(),
            TextInput::make('email')->label('E-mail')->email()->required(),
            TextInput::make('phone')->label('Téléphone')->required(),
            Select::make('product_id')->label('Produit')->relationship('product', 'name')->searchable()->preload(),
            TextInput::make('quantity')->label('Quantité')->numeric()->minValue(1)->default(1)->required(),
            Select::make('status')
                ->label('Statut')
                ->options(collect(SubscriptionStatus::cases())->mapWithKeys(fn (SubscriptionStatus $s) => [$s->value => $s->label()]))
                ->required(),
            CheckboxList::make('delivery_months')
                ->label('Mois de livraison')
                ->options([
                    'octubre' => 'Octobre', 'noviembre' => 'Novembre', 'diciembre' => 'Décembre',
                    'enero' => 'Janvier', 'febrero' => 'Février', 'marzo' => 'Mars',
                ])
                ->columns(3)
                ->columnSpanFull(),
            Textarea::make('notes')->label('Notes')->columnSpanFull(),
        ]);
    }
}
