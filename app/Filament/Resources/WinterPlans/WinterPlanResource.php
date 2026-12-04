<?php

namespace App\Filament\Resources\WinterPlans;

use App\Filament\Resources\WinterPlans\Pages\CreateWinterPlan;
use App\Filament\Resources\WinterPlans\Pages\EditWinterPlan;
use App\Filament\Resources\WinterPlans\Pages\ListWinterPlans;
use App\Filament\Resources\WinterPlans\Schemas\WinterPlanForm;
use App\Filament\Resources\WinterPlans\Tables\WinterPlansTable;
use App\Models\WinterPlan;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class WinterPlanResource extends Resource
{
    protected static ?string $model = WinterPlan::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static string|UnitEnum|null $navigationGroup = 'Suscripciones y Promos';

    protected static ?string $navigationLabel = 'Plan Invierno';

    protected static ?string $modelLabel = 'Plan Invierno';

    protected static ?string $pluralModelLabel = 'Planes Invierno';

    public static function form(Schema $schema): Schema
    {
        return WinterPlanForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return WinterPlansTable::configure($table);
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
            'index' => ListWinterPlans::route('/'),
            'create' => CreateWinterPlan::route('/create'),
            'edit' => EditWinterPlan::route('/{record}/edit'),
        ];
    }
}
