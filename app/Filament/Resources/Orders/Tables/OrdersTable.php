<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Actions\ExportCsvAction;
use App\Actions\GenerateInvoicePdfAction;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('order_number')
                    ->label('Commande')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Client')
                    ->searchable(),
                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof OrderStatus ? $state->label() : $state),
                TextColumn::make('payment_status')
                    ->label('Paiement')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof PaymentStatus ? $state->label() : $state),
                TextColumn::make('total')
                    ->label('Total')
                    ->money('EUR')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(collect(OrderStatus::cases())->mapWithKeys(fn (OrderStatus $s) => [$s->value => $s->label()])),
                SelectFilter::make('payment_status')
                    ->label('Paiement')
                    ->options(collect(PaymentStatus::cases())->mapWithKeys(fn (PaymentStatus $s) => [$s->value => $s->label()])),
            ])
            ->headerActions([
                Action::make('export_all')
                    ->label('Exporter CSV (Toutes)')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportOrders()),
                Action::make('export_lena')
                    ->label('CSV Bois (Leña)')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportOrders('lena')),
                Action::make('export_ps5')
                    ->label('CSV PS5')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportOrders('ps5')),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('invoice_pdf')
                    ->label('Facture PDF')
                    ->visible(fn (Order $record) => $record->invoice !== null)
                    ->action(fn (Order $record, GenerateInvoicePdfAction $pdf) => $pdf->download($record->invoice)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
