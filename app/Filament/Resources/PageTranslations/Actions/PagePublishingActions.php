<?php

namespace App\Filament\Resources\PageTranslations\Actions;

use App\ContentStatus;
use App\Models\PageTranslation;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

final class PagePublishingActions
{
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

                Notification::make()
                    ->warning()
                    ->title('Halaman ditarik dari publik')
                    ->send();
            });
    }
}
