<?php

namespace App\Filament\Resources\StoveAdviceRequests;

use App\Filament\Resources\StoveAdviceRequests\Pages\CreateStoveAdviceRequest;
use App\Filament\Resources\StoveAdviceRequests\Pages\EditStoveAdviceRequest;
use App\Filament\Resources\StoveAdviceRequests\Pages\ListStoveAdviceRequests;
use App\Filament\Resources\StoveAdviceRequests\Schemas\StoveAdviceRequestForm;
use App\Filament\Resources\StoveAdviceRequests\Tables\StoveAdviceRequestsTable;
use App\Models\StoveAdviceRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class StoveAdviceRequestResource extends Resource
{
    protected static ?string $model = StoveAdviceRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedWrenchScrewdriver;

    protected static string|UnitEnum|null $navigationGroup = 'Contenu et Support';

    protected static ?string $navigationLabel = 'Conseils poêles';

    protected static ?string $modelLabel = 'Demande de conseil';

    protected static ?string $pluralModelLabel = 'Demandes de conseil';

    public static function form(Schema $schema): Schema
    {
        return StoveAdviceRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StoveAdviceRequestsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStoveAdviceRequests::route('/'),
            'create' => CreateStoveAdviceRequest::route('/create'),
            'edit' => EditStoveAdviceRequest::route('/{record}/edit'),
        ];
    }
}
