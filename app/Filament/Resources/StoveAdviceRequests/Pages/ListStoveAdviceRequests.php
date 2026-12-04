<?php

namespace App\Filament\Resources\StoveAdviceRequests\Pages;

use App\Filament\Resources\StoveAdviceRequests\StoveAdviceRequestResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListStoveAdviceRequests extends ListRecords
{
    protected static string $resource = StoveAdviceRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
