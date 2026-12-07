<?php

namespace App\Filament\Resources\ContentRevisions\Tables;

use App\ContentStatus;
use App\Models\ContentRevision;
use App\Models\PageTranslation;
use App\RevisionStatus;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContentRevisionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('content_snapshot.title')
                    ->label('Judul')
                    ->wrap()
                    ->limit(60),
                TextColumn::make('entity_type')
                    ->label('Tipe')
                    ->formatStateUsing(fn (string $state): string => class_basename($state)),
                TextColumn::make('locale')->label('Bahasa')->badge()->formatStateUsing(fn (string $state): string => strtoupper($state)),
                TextColumn::make('revision_number')->label('Revisi'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (RevisionStatus $state): string => $state->label())
                    ->color(fn (RevisionStatus $state): string => $state->color()),
                TextColumn::make('submitter.name')->label('Pengaju'),
                TextColumn::make('created_at')->label('Diajukan')->dateTime('d M Y H:i'),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(RevisionStatus::cases())
                        ->mapWithKeys(fn (RevisionStatus $status): array => [$status->value => $status->label()])
                        ->all()),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                Action::make('approve')
                    ->label('Setujui')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->authorize('approve')
                    ->visible(fn (ContentRevision $record): bool => $record->status === RevisionStatus::Review)
                    ->requiresConfirmation()
                    ->action(function (ContentRevision $record): void {
                        $record->update([
                            'status' => RevisionStatus::Approved,
                            'reviewed_by' => auth()->id(),
                            'decision_at' => now(),
                        ]);
                        Audit::log('revision.approved', $record, 'Revisi disetujui');
                        Notification::make()->success()->title('Revisi disetujui')->send();
                    }),
                Action::make('reject')
                    ->label('Kembalikan')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->authorize('reject')
                    ->visible(fn (ContentRevision $record): bool => $record->status === RevisionStatus::Review)
                    ->schema([
                        Textarea::make('note')->label('Alasan')->required()->rows(3)->maxLength(1000),
                    ])
                    ->action(function (ContentRevision $record, array $data): void {
                        $record->update([
                            'status' => RevisionStatus::Rejected,
                            'reviewed_by' => auth()->id(),
                            'decision_at' => now(),
                            'note' => $data['note'],
                        ]);
                        Audit::log('revision.rejected', $record, 'Revisi dikembalikan');
                        Notification::make()->warning()->title('Revisi dikembalikan')->send();
                    }),
                Action::make('publish')
                    ->label('Terbitkan')
                    ->icon('heroicon-o-arrow-up-tray')
                    ->color('success')
                    ->authorize('publish')
                    ->visible(fn (ContentRevision $record): bool => $record->status === RevisionStatus::Approved)
                    ->requiresConfirmation()
                    ->action(function (ContentRevision $record): void {
                        if ($record->entity_type === PageTranslation::class) {
                            $translation = PageTranslation::query()->find($record->entity_id);

                            if ($translation) {
                                $snapshot = $record->content_snapshot;

                                $translation->update([
                                    'title' => $snapshot['title'] ?? $translation->title,
                                    'slug' => $snapshot['slug'] ?? $translation->slug,
                                    'blocks' => $snapshot['blocks'] ?? $translation->blocks,
                                    'meta_title' => $snapshot['meta_title'] ?? $translation->meta_title,
                                    'meta_description' => $snapshot['meta_description'] ?? $translation->meta_description,
                                    'status' => ContentStatus::Published,
                                ]);

                                $translation->page()->update([
                                    'status' => ContentStatus::Published,
                                    'published_at' => now(),
                                ]);
                            }
                        }

                        $record->update([
                            'status' => RevisionStatus::Published,
                            'decision_at' => now(),
                        ]);
                        Audit::log('revision.published', $record, 'Revisi diterbitkan');
                        Notification::make()->success()->title('Revisi diterbitkan')->send();
                    }),
            ]);
    }
}
