<?php

namespace App\Filament\Resources\PageTranslations\Tables;

use App\ContentStatus;
use App\Filament\Resources\PageTranslations\Actions\PagePublishingActions;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PageTranslationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('locale')
                    ->label('Bahasa')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state))
                    ->color(fn (string $state): string => $state === 'id' ? 'primary' : 'gray')
                    ->sortable(),
                TextColumn::make('page.page_key')
                    ->label('Halaman')
                    ->formatStateUsing(fn (?string $state): string => config("page-blocks.{$state}.label", (string) $state))
                    ->sortable(),
                TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ContentStatus $state): string => $state->label())
                    ->color(fn (ContentStatus $state): string => $state->color()),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('locale')
                    ->label('Bahasa')
                    ->options(['id' => 'Indonesia', 'en' => 'English']),
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ContentStatus::cases())
                        ->mapWithKeys(fn (ContentStatus $status): array => [$status->value => $status->label()])
                        ->all()),
            ])
            ->recordActions([
                EditAction::make(),
                PagePublishingActions::preview(),
                PagePublishingActions::publish(),
                PagePublishingActions::unpublish(),
            ]);
    }
}
