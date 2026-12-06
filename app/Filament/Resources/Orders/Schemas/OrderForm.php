<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        $isPreparateur = auth()->user()?->hasRole(UserRole::Preparateur) ?? false;

        return $schema
            ->components([
                Section::make('État de la commande')
                    ->columns(2)
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Numéro')
                            ->disabled(),
                        Select::make('status')
                            ->label('Statut de préparation')
                            ->options(collect(OrderStatus::cases())->mapWithKeys(fn (OrderStatus $s) => [$s->value => $s->label()]))
                            ->required(),
                        Select::make('payment_status')
                            ->label('Statut de paiement')
                            ->options(collect(PaymentStatus::cases())->mapWithKeys(fn (PaymentStatus $s) => [$s->value => $s->label()]))
                            ->disabled($isPreparateur),
                        TextInput::make('total')
                            ->label('Total (€)')
                            ->disabled(),
                    ]),

                Section::make('Paiement par virement')
                    ->description('Informations déclarées par le client et justificatif joint.')
                    ->schema([
                        View::make('filament.orders.payment-proof'),
                    ])
                    ->visibleOn('edit'),

                Section::make('Client et notes')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')->label('Client')->disabled($isPreparateur),
                        TextInput::make('customer_email')->label('E-mail')->disabled($isPreparateur),
                        TextInput::make('customer_phone')->label('Téléphone')->disabled($isPreparateur),
                        Textarea::make('notes')->label('Notes internes')->disabled($isPreparateur)->columnSpanFull(),
                    ]),
            ]);
    }
}
