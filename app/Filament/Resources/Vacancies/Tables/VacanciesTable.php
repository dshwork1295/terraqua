<?php

namespace App\Filament\Resources\Vacancies\Tables;

use App\Models\Vacancy;
use App\Support\Audit;
use App\VacancyStatus;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VacanciesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('translations.title')->label('Judul')->listWithLineBreaks()->limitList(2),
                TextColumn::make('department')->label('Departemen'),
                TextColumn::make('location')->label('Lokasi'),
                TextColumn::make('close_at')->label('Ditutup')->date('d M Y')->placeholder('—'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (VacancyStatus $state): string => $state->label())
                    ->color(fn (VacancyStatus $state): string => $state->color()),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('publish')
                    ->label('Terbitkan')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (Vacancy $record): bool => $record->status !== VacancyStatus::Published)
                    ->action(function (Vacancy $record): void {
                        $record->update(['status' => VacancyStatus::Published]);
                        Audit::log('vacancy.published', $record, 'Lowongan diterbitkan');
                        Notification::make()->success()->title('Lowongan diterbitkan')->send();
                    }),
                Action::make('close')
                    ->label('Tutup')
                    ->icon('heroicon-o-x-mark')
                    ->color('warning')
                    ->visible(fn (Vacancy $record): bool => $record->status === VacancyStatus::Published)
                    ->action(function (Vacancy $record): void {
                        $record->update(['status' => VacancyStatus::Closed]);
                        Audit::log('vacancy.closed', $record, 'Lowongan ditutup');
                        Notification::make()->warning()->title('Lowongan ditutup')->send();
                    }),
            ]);
    }
}
