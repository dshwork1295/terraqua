<?php

namespace App\Filament\Resources\Complaints\Tables;

use App\ComplaintStatus;
use App\Filament\Resources\Complaints\Actions\ComplaintActions;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ComplaintsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ticket_number')->label('Tiket')->searchable()->copyable(),
                TextColumn::make('category')->label('Kategori')->badge(),
                TextColumn::make('location')->label('Lokasi')->limit(30),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ComplaintStatus $state): string => $state->label())
                    ->color(fn (ComplaintStatus $state): string => $state->color()),
                TextColumn::make('assignee.name')->label('Petugas')->placeholder('—'),
                TextColumn::make('resolution_due_at')
                    ->label('Tenggat')
                    ->dateTime('d M Y H:i')
                    ->color(fn ($record) => $record->isOverdue() ? 'danger' : 'gray'),
                TextColumn::make('created_at')->label('Masuk')->dateTime('d M Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ComplaintStatus::cases())
                        ->mapWithKeys(fn (ComplaintStatus $status): array => [$status->value => $status->label()])
                        ->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                ComplaintActions::followUp(),
            ]);
    }
}
