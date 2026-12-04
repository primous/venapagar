<?php

namespace App\Filament\Resources\StoveAdviceRequests\Pages;

use App\Filament\Resources\StoveAdviceRequests\StoveAdviceRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStoveAdviceRequest extends EditRecord
{
    protected static string $resource = StoveAdviceRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
