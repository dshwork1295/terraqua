<?php

namespace App\Filament\Resources\NewsTags\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsTagsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_id')->label('Nama (ID)')->searchable(),
                TextColumn::make('name_en')->label('Nama (EN)')->placeholder('—'),
                TextColumn::make('slug')->label('Slug'),
                TextColumn::make('articles_count')->label('Artikel')->counts('articles'),
            ])
            ->defaultSort('name_id')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
