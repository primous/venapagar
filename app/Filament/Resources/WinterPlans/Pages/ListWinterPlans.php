<?php

namespace App\Filament\Resources\WinterPlans\Pages;

use App\Filament\Resources\WinterPlans\WinterPlanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListWinterPlans extends ListRecords
{
    protected static string $resource = WinterPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
