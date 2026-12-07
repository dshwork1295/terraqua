<?php

namespace App\Filament\Resources\PageTranslations;

use App\Filament\Resources\PageTranslations\Pages\EditPageTranslation;
use App\Filament\Resources\PageTranslations\Pages\ListPageTranslations;
use App\Filament\Resources\PageTranslations\Schemas\PageTranslationForm;
use App\Filament\Resources\PageTranslations\Tables\PageTranslationsTable;
use App\Models\PageTranslation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PageTranslationResource extends Resource
{
    protected static ?string $model = PageTranslation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return 'Halaman';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Halaman';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * @return Builder<PageTranslation>
     */
    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('page');
    }

    public static function form(Schema $schema): Schema
    {
        return PageTranslationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PageTranslationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPageTranslations::route('/'),
            'edit' => EditPageTranslation::route('/{record}/edit'),
        ];
    }
}
