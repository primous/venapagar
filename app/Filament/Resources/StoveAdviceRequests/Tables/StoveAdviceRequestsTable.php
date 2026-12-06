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
                TextColumn::make('name')->label('Client')->searchable(),
                TextColumn::make('surface_m2')->label('Surface m²')->numeric(),
                TextColumn::make('housing_type')->label('Logement'),
                TextColumn::make('budget_eur')->label('Budget €')->numeric(),
                IconColumn::make('is_handled')->label('Traité')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_handled')->label('Traité'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
