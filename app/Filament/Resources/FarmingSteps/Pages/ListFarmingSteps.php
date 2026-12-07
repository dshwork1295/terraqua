<?php

namespace App\Filament\Resources\FarmingSteps\Pages;

use App\Filament\Resources\FarmingSteps\FarmingStepResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFarmingSteps extends ListRecords
{
    protected static string $resource = FarmingStepResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
