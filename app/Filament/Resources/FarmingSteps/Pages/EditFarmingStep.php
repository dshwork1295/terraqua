<?php

namespace App\Filament\Resources\FarmingSteps\Pages;

use App\Filament\Resources\FarmingSteps\FarmingStepResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFarmingStep extends EditRecord
{
    protected static string $resource = FarmingStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
