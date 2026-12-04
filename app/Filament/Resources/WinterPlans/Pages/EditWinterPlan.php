<?php

namespace App\Filament\Resources\WinterPlans\Pages;

use App\Filament\Resources\WinterPlans\WinterPlanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditWinterPlan extends EditRecord
{
    protected static string $resource = WinterPlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
