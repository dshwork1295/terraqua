<?php

namespace App\Filament\Resources\GalleryItems\Tables;

use App\ContentStatus;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GalleryItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('media.storage_key')
                    ->label('Pratinjau')
                    ->disk('public')
                    ->height(48),
                TextColumn::make('album.translations.title')
                    ->label('Album')
                    ->listWithLineBreaks()
                    ->limitList(1)
                    ->placeholder('—'),
                TextColumn::make('caption')
                    ->label('Keterangan')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ContentStatus $state): string => $state->label())
                    ->color(fn (ContentStatus $state): string => $state->color()),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
                Action::make('publish')
                    ->label('Terbitkan')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->authorize('publish')
                    ->visible(fn ($record): bool => $record->status !== ContentStatus::Published)
                    ->action(function ($record): void {
                        $record->update(['status' => ContentStatus::Published]);

                        Notification::make()->success()->title('Item galeri diterbitkan')->send();
                    }),
                Action::make('unpublish')
                    ->label('Tarik')
                    ->icon(Heroicon::OutlinedArrowUturnLeft)
                    ->color('warning')
                    ->authorize('publish')
                    ->visible(fn ($record): bool => $record->status === ContentStatus::Published)
                    ->action(function ($record): void {
                        $record->update(['status' => ContentStatus::Draft]);

                        Notification::make()->warning()->title('Item galeri ditarik')->send();
                    }),
            ]);
    }
}
