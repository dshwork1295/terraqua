<?php

namespace App\Filament\Resources\MediaAssets\Tables;

use App\MediaVisibility;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Number;

class MediaAssetsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('storage_key')
                    ->label('Pratinjau')
                    ->disk('public')
                    ->height(48),
                TextColumn::make('alt')
                    ->label('Teks alternatif')
                    ->searchable()
                    ->wrap(),
                TextColumn::make('mime')
                    ->label('Tipe')
                    ->toggleable(),
                TextColumn::make('size_bytes')
                    ->label('Ukuran')
                    ->formatStateUsing(fn (int $state): string => Number::fileSize($state)),
                TextColumn::make('visibility')
                    ->label('Visibilitas')
                    ->badge()
                    ->formatStateUsing(fn (MediaVisibility $state): string => $state->label())
                    ->color(fn (MediaVisibility $state): string => $state === MediaVisibility::Public ? 'success' : 'gray'),
                TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('updated_at', 'desc');
    }
}
