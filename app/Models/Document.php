<?php

namespace App\Models;

use App\DocumentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'title', 'category', 'media_asset_id', 'file_path', 'original_name', 'size_bytes', 'version',
    'effective_date', 'status', 'approved_by', 'approved_at', 'published_at',
])]
class Document extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'status' => DocumentStatus::class,
            'effective_date' => 'date',
            'approved_at' => 'datetime',
            'published_at' => 'datetime',
            'size_bytes' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Document $document): void {
            if ($document->isDirty('file_path') && filled($document->file_path)) {
                $disk = Storage::disk('local');

                if ($disk->exists($document->file_path)) {
                    $document->size_bytes = $disk->size($document->file_path) ?: 0;
                }
            }
        });
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function media(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'media_asset_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * @param  Builder<Document>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', DocumentStatus::Published);
    }
}
