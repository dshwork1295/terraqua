<?php

namespace App\Filament\Resources\Products\Tables;

use App\ContentStatus;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('translations.name')
                    ->label('Nama')
                    ->listWithLineBreaks()
                    ->limitList(2)
                    ->searchable(),
                TextColumn::make('species')
                    ->label('Spesies')
                    ->placeholder('Belum disahkan'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ContentStatus $state): string => $state->label())
                    ->color(fn (ContentStatus $state): string => $state->color()),
                TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ContentStatus::cases())
                        ->mapWithKeys(fn (ContentStatus $status): array => [$status->value => $status->label()])
                        ->all()),
            ])
            ->defaultSort('sort_order')
            ->reorderable('sort_order')
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
