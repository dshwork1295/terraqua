<?php

namespace App\Filament\Resources\SlaPolicies\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SlaPoliciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('category')->label('Kategori'),
                TextColumn::make('response_hours')->label('Respons (jam)'),
                TextColumn::make('resolution_hours')->label('Penyelesaian (jam)'),
                TextColumn::make('calendar')->label('Kalender'),
                TextColumn::make('version')->label('Versi'),
                IconColumn::make('active')->label('Aktif')->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
