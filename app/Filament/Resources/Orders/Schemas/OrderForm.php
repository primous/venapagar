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
                Section::make('Estado del pedido')
                    ->columns(2)
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Número')
                            ->disabled(),
                        Select::make('status')
                            ->label('Estado de preparación')
                            ->options(collect(OrderStatus::cases())->mapWithKeys(fn (OrderStatus $s) => [$s->value => $s->label()]))
                            ->required(),
                        Select::make('payment_status')
                            ->label('Estado de pago')
                            ->options(collect(PaymentStatus::cases())->mapWithKeys(fn (PaymentStatus $s) => [$s->value => $s->label()]))
                            ->disabled($isPreparateur),
                        TextInput::make('total')
                            ->label('Total (€)')
                            ->disabled(),
                    ]),

                Section::make('Pago por transferencia')
                    ->description('Datos declarados por el cliente y justificante adjunto.')
                    ->schema([
                        View::make('filament.orders.payment-proof'),
                    ])
                    ->visibleOn('edit'),

                Section::make('Cliente y notas')
                    ->columns(2)
                    ->schema([
                        TextInput::make('customer_name')->label('Cliente')->disabled($isPreparateur),
                        TextInput::make('customer_email')->label('Correo')->disabled($isPreparateur),
                        TextInput::make('customer_phone')->label('Teléfono')->disabled($isPreparateur),
                        Textarea::make('notes')->label('Notas internas')->disabled($isPreparateur)->columnSpanFull(),
                    ]),
            ]);
    }
}
