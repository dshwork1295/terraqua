<?php

namespace App\Filament\Resources\ContentRevisions;

use App\Filament\Resources\ContentRevisions\Pages\ListContentRevisions;
use App\Filament\Resources\ContentRevisions\Tables\ContentRevisionsTable;
use App\Models\ContentRevision;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ContentRevisionResource extends Resource
{
    protected static ?string $model = ContentRevision::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentCheck;

    protected static ?int $navigationSort = 11;

    public static function getModelLabel(): string
    {
        return 'Revisi konten';
    }

    public static function getPluralModelLabel(): string
    {
        return 'Revisi konten';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    /**
     * @return Builder<ContentRevision>
     */
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (! auth()->user()?->isAdmin()) {
            $query->where('submitted_by', auth()->id());
        }

        return $query;
    }

    public static function table(Table $table): Table
    {
        return ContentRevisionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListContentRevisions::route('/'),
        ];
    }
}
