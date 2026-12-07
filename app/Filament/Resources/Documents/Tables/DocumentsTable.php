<?php

namespace App\Filament\Resources\Documents\Tables;

use App\DocumentStatus;
use App\Models\Document;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DocumentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->label('Judul')->searchable()->wrap(),
                TextColumn::make('category')->label('Kategori')->placeholder('—'),
                TextColumn::make('version')->label('Versi'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (DocumentStatus $state): string => $state->label())
                    ->color(fn (DocumentStatus $state): string => $state->color()),
                TextColumn::make('effective_date')->label('Berlaku')->date('d M Y')->placeholder('—'),
                TextColumn::make('published_at')->label('Terbit')->dateTime('d M Y H:i')->placeholder('—'),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
                Action::make('publish')
                    ->label('Terbitkan')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->authorize('publish')
                    ->visible(fn (Document $record): bool => $record->status !== DocumentStatus::Published)
                    ->requiresConfirmation()
                    ->action(function (Document $record): void {
                        $record->update([
                            'status' => DocumentStatus::Published,
                            'approved_by' => auth()->id(),
                            'approved_at' => now(),
                            'published_at' => now(),
                        ]);
                        Audit::log('document.published', $record, 'Dokumen diterbitkan');
                    }),
                Action::make('revoke')
                    ->label('Cabut')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->authorize('publish')
                    ->visible(fn (Document $record): bool => $record->status === DocumentStatus::Published)
                    ->requiresConfirmation()
                    ->action(function (Document $record): void {
                        $record->update(['status' => DocumentStatus::Revoked]);
                        Audit::log('document.revoked', $record, 'Dokumen dicabut');
                    }),
            ]);
    }
}
