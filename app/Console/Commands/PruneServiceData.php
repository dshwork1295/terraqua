<?php

namespace App\Console\Commands;

use App\Models\Application;
use App\Models\Complaint;
use App\Models\Inquiry;
use App\Models\ServiceAttachment;
use App\Support\Audit;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class PruneServiceData extends Command
{
    protected $signature = 'app:prune-service-data {--days=}';

    protected $description = 'Delete expired service records and their private attachments.';

    public function handle(): int
    {
        $days = (int) ($this->option('days') ?: config('terraqua.retention_days', 365));
        $cutoff = now()->subDays($days);
        $deleted = 0;

        foreach ([Inquiry::class, Complaint::class, Application::class] as $model) {
            $model::query()
                ->where('created_at', '<', $cutoff)
                ->chunkById(50, function ($records) use (&$deleted): void {
                    foreach ($records as $record) {
                        $this->deleteAttachments($record);
                        $record->delete();
                        $deleted++;
                    }
                });
        }

        Audit::log('retention.cleanup', null, "Retensi {$days} hari: {$deleted} record dihapus");
        $this->info("Deleted {$deleted} expired records older than {$days} days.");

        return self::SUCCESS;
    }

    private function deleteAttachments(Model $record): void
    {
        $attachments = ServiceAttachment::query()
            ->where('entity_type', $record::class)
            ->where('entity_id', $record->getKey())
            ->with('media')
            ->get();

        foreach ($attachments as $attachment) {
            $media = $attachment->media;

            if ($media) {
                Storage::disk($media->disk)->delete($media->storage_key);
                $media->delete();
            }

            $attachment->delete();
        }

        if ($record instanceof Application && $record->cv) {
            Storage::disk($record->cv->disk)->delete($record->cv->storage_key);
            $record->cv->delete();
        }
    }
}
