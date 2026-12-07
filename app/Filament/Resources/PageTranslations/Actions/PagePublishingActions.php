<?php

namespace App\Filament\Resources\PageTranslations\Actions;

use App\ContentStatus;
use App\Models\PageTranslation;
use App\Support\Audit;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\URL;

final class PagePublishingActions
{
    public static function preview(): Action
    {
        return Action::make('preview')
            ->label('Pratinjau')
            ->icon(Heroicon::OutlinedEye)
            ->color('gray')
            ->authorize('view')
            ->url(fn (PageTranslation $record): string => URL::temporarySignedRoute(
                'preview.pages.show',
                now()->addMinutes(30),
                ['translation' => $record->id],
            ), shouldOpenInNewTab: true);
    }

    public static function publish(): Action
    {
        return Action::make('publish')
            ->label('Terbitkan')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->requiresConfirmation()
            ->authorize('publish')
            ->visible(fn (PageTranslation $record): bool => $record->status !== ContentStatus::Published)
            ->action(function (PageTranslation $record): void {
                $record->update(['status' => ContentStatus::Published]);

                $record->page()->update([
                    'status' => ContentStatus::Published,
                    'published_at' => now(),
                ]);
                $record->page()->increment('version');

                Audit::log('page.published', $record, 'Halaman diterbitkan');

                Notification::make()
                    ->success()
                    ->title('Halaman diterbitkan')
                    ->send();
            });
    }

    public static function unpublish(): Action
    {
        return Action::make('unpublish')
            ->label('Tarik dari publik')
            ->icon(Heroicon::OutlinedArrowUturnLeft)
            ->color('warning')
            ->requiresConfirmation()
            ->authorize('publish')
            ->visible(fn (PageTranslation $record): bool => $record->status === ContentStatus::Published)
            ->action(function (PageTranslation $record): void {
                $record->update(['status' => ContentStatus::Draft]);

                $record->page()->update([
                    'status' => ContentStatus::Draft,
                    'published_at' => null,
                ]);
                $record->page()->increment('version');

                Audit::log('page.unpublished', $record, 'Halaman ditarik dari publik');

                Notification::make()
                    ->warning()
                    ->title('Halaman ditarik dari publik')
                    ->send();
            });
    }
}
