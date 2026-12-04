<?php

namespace App\Filament\Resources\Users\Tables;

use App\Actions\ExportCsvAction;
use App\Enums\UserRole;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('Nombre')->searchable()->sortable(),
                TextColumn::make('email')->label('Correo')->searchable(),
                TextColumn::make('role')
                    ->label('Rol')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof UserRole ? $state->label() : $state),
                TextColumn::make('orders_count')->label('Pedidos')->counts('orders'),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rol')
                    ->options(collect(UserRole::cases())->mapWithKeys(fn (UserRole $r) => [$r->value => $r->label()])),
            ])
            ->headerActions([
                Action::make('export_customers')
                    ->label('Exportar clientes CSV')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportCustomers()),
                Action::make('export_customers_lena')
                    ->label('Clientes Leña CSV')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportCustomers('lena')),
                Action::make('export_customers_ps5')
                    ->label('Clientes PS5 CSV')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportCustomers('ps5')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
