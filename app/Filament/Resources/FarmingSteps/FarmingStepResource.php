<?php

namespace App\Filament\Resources\FarmingSteps;

use App\Filament\Resources\FarmingSteps\Pages\CreateFarmingStep;
use App\Filament\Resources\FarmingSteps\Pages\EditFarmingStep;
use App\Filament\Resources\FarmingSteps\Pages\ListFarmingSteps;
use App\Filament\Resources\FarmingSteps\Schemas\FarmingStepForm;
use App\Filament\Resources\FarmingSteps\Tables\FarmingStepsTable;
use App\Models\FarmingStep;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FarmingStepResource extends Resource
{
    protected static ?string $model = FarmingStep::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowTrendingUp;

    protected static ?int $navigationSort = 9;

    public static function getModelLabel(): string
    {
        return 'Tahap budidaya';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Tahap budidaya';
    }

    public static function form(Schema $schema): Schema
    {
        return FarmingStepForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FarmingStepsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFarmingSteps::route('/'),
            'create' => CreateFarmingStep::route('/create'),
            'edit' => EditFarmingStep::route('/{record}/edit'),
        ];
    }
}
