<?php

namespace App\Filament\Resources\NewsArticles\Tables;

use App\ContentStatus;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class NewsArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('translations.title')
                    ->label('Judul')
                    ->listWithLineBreaks()
                    ->limitList(2)
                    ->searchable(),
                TextColumn::make('category.name_id')
                    ->label('Kategori')
                    ->placeholder('—'),
                IconColumn::make('featured')
                    ->label('Unggulan')
                    ->boolean(),
                IconColumn::make('is_official')
                    ->label('Resmi')
                    ->boolean(),
                TextColumn::make('published_at')
                    ->label('Terbit')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ContentStatus $state): string => $state->label())
                    ->color(fn (ContentStatus $state): string => $state->color()),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ContentStatus::cases())
                        ->mapWithKeys(fn (ContentStatus $status): array => [$status->value => $status->label()])
                        ->all()),
                SelectFilter::make('is_official')
                    ->label('Pengumuman resmi')
                    ->options([1 => 'Ya', 0 => 'Tidak']),
            ])
            ->defaultSort('published_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
