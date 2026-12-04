<?php

namespace App\Filament\Resources\StoveAdviceRequests\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class StoveAdviceRequestsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Cliente')->searchable(),
                TextColumn::make('surface_m2')->label('Superficie m²')->numeric(),
                TextColumn::make('housing_type')->label('Vivienda'),
                TextColumn::make('budget_eur')->label('Presupuesto €')->numeric(),
                IconColumn::make('is_handled')->label('Atendido')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_handled')->label('Atendido'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
