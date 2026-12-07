<?php

namespace App\Filament\Resources\PageTranslations\Pages;

use App\ContentStatus;
use App\Filament\Resources\PageTranslations\Actions\PagePublishingActions;
use App\Filament\Resources\PageTranslations\PageTranslationResource;
use App\Models\ContentRevision;
use App\Models\PageTranslation;
use App\RevisionStatus;
use App\Support\Audit;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

class EditPageTranslation extends EditRecord
{
    protected static string $resource = PageTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            PagePublishingActions::preview(),
            PagePublishingActions::publish(),
            PagePublishingActions::unpublish(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $user = auth()->user();

        if ($record instanceof PageTranslation && $user?->isPublikasi() && $record->status === ContentStatus::Published) {
            $number = (int) ContentRevision::query()
                ->where('entity_type', PageTranslation::class)
                ->where('entity_id', $record->id)
                ->where('locale', $record->locale)
                ->max('revision_number') + 1;

            ContentRevision::create([
                'entity_type' => PageTranslation::class,
                'entity_id' => $record->id,
                'locale' => $record->locale,
                'revision_number' => $number,
                'content_snapshot' => Arr::only($data, ['title', 'slug', 'blocks', 'meta_title', 'meta_description']),
                'status' => RevisionStatus::Review,
                'submitted_by' => $user->id,
            ]);

            Audit::log('revision.submitted', $record, 'Revisi halaman diajukan oleh Publikasi');

            Notification::make()
                ->success()
                ->title('Revisi diajukan')
                ->body('Versi publik saat ini tetap tayang sampai Admin menyetujui dan menerbitkan revisi.')
                ->send();

            return $record;
        }

        return parent::handleRecordUpdate($record, $data);
    }
}
