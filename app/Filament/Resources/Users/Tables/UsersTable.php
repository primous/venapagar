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
                TextColumn::make('name')->label('Nom')->searchable()->sortable(),
                TextColumn::make('email')->label('E-mail')->searchable(),
                TextColumn::make('role')
                    ->label('Rôle')
                    ->badge()
                    ->formatStateUsing(fn ($state) => $state instanceof UserRole ? $state->label() : $state),
                TextColumn::make('orders_count')->label('Commandes')->counts('orders'),
            ])
            ->filters([
                SelectFilter::make('role')
                    ->label('Rôle')
                    ->options(collect(UserRole::cases())->mapWithKeys(fn (UserRole $r) => [$r->value => $r->label()])),
            ])
            ->headerActions([
                Action::make('export_customers')
                    ->label('Exporter clients CSV')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportCustomers()),
                Action::make('export_customers_lena')
                    ->label('Clients Bois (Leña) CSV')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportCustomers('lena')),
                Action::make('export_customers_ps5')
                    ->label('Clients PS5 CSV')
                    ->action(fn (ExportCsvAction $csv) => $csv->exportCustomers('ps5')),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
