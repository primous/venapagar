<?php

namespace App\Filament\Resources\PackRules\Pages;

use App\Filament\Resources\PackRules\PackRuleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPackRules extends ListRecords
{
    protected static string $resource = PackRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
