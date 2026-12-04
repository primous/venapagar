<?php

namespace App\Filament\Resources\PackRules\Pages;

use App\Filament\Resources\PackRules\PackRuleResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPackRule extends EditRecord
{
    protected static string $resource = PackRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
