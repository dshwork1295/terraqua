<?php

namespace App\Filament\Resources\Applications\Tables;

use App\ApplicationStatus;
use App\Models\Application;
use App\Models\ApplicationEvent;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ApplicationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')->label('Referensi')->searchable()->copyable(),
                TextColumn::make('full_name')->label('Nama')->searchable(),
                TextColumn::make('email')->label('Email')->searchable(),
                TextColumn::make('vacancy.translations.title')->label('Lowongan')->limitList(1),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (ApplicationStatus $state): string => $state->label())
                    ->color(fn (ApplicationStatus $state): string => $state->color()),
                TextColumn::make('received_at')->label('Diterima')->dateTime('d M Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(collect(ApplicationStatus::cases())
                        ->mapWithKeys(fn (ApplicationStatus $status): array => [$status->value => $status->label()])
                        ->all()),
            ])
            ->defaultSort('received_at', 'desc')
            ->recordActions([
                Action::make('cv')
                    ->label('CV')
                    ->icon('heroicon-o-document-arrow-down')
                    ->url(fn (Application $record): string => route('applications.cv', ['application' => $record->id]), shouldOpenInNewTab: true)
                    ->visible(fn (Application $record): bool => filled($record->cv_asset_id)),
                EditAction::make(),
                Action::make('updateStatus')
                    ->label('Status')
                    ->icon('heroicon-o-arrow-path')
                    ->schema([
                        Select::make('status')
                            ->label('Status baru')
                            ->options(collect(ApplicationStatus::cases())
                                ->mapWithKeys(fn (ApplicationStatus $status): array => [$status->value => $status->label()])
                                ->all())
                            ->required(),
                        Textarea::make('note')->label('Catatan')->rows(3)->maxLength(1000),
                    ])
                    ->action(function (Application $record, array $data): void {
                        $from = $record->status;
                        $to = ApplicationStatus::from($data['status']);

                        $record->update(['status' => $to]);

                        ApplicationEvent::create([
                            'application_id' => $record->id,
                            'actor_id' => auth()->id(),
                            'from_status' => $from->value,
                            'to_status' => $to->value,
                            'note' => $data['note'] ?? null,
                        ]);

                        Audit::log('application.status', $record, 'Status lamaran diperbarui');
                        Notification::make()->success()->title('Status lamaran diperbarui')->send();
                    }),
            ]);
    }
}
