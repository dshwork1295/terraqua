<?php

namespace App\Filament\Resources\NewsCategories\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsCategoriesTable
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
            ->defaultSort('sort_order')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
