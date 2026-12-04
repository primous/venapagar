<?php

namespace App\Filament\Resources\PackRules;

use App\Filament\Resources\PackRules\Pages\CreatePackRule;
use App\Filament\Resources\PackRules\Pages\EditPackRule;
use App\Filament\Resources\PackRules\Pages\ListPackRules;
use App\Filament\Resources\PackRules\Schemas\PackRuleForm;
use App\Filament\Resources\PackRules\Tables\PackRulesTable;
use App\Models\PackRule;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PackRuleResource extends Resource
{
    protected static ?string $model = PackRule::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;

    protected static string|UnitEnum|null $navigationGroup = 'Suscripciones y Promos';

    protected static ?string $navigationLabel = 'Reglas Pack PS5';

    protected static ?string $modelLabel = 'Regla Pack';

    protected static ?string $pluralModelLabel = 'Reglas Pack';

    public static function form(Schema $schema): Schema
    {
        return PackRuleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PackRulesTable::configure($table);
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
            'index' => ListPackRules::route('/'),
            'create' => CreatePackRule::route('/create'),
            'edit' => EditPackRule::route('/{record}/edit'),
        ];
    }
}
