<?php

namespace App\Models;

use App\MediaVisibility;
use App\ScanStatus;
use Database\Factories\MediaAssetFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['disk', 'storage_key', 'mime', 'width', 'height', 'size_bytes', 'alt', 'caption', 'visibility', 'scan_status', 'checksum', 'uploaded_by'])]
class MediaAsset extends Model
{
    /** @use HasFactory<MediaAssetFactory> */
    use HasFactory, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'visibility' => MediaVisibility::class,
            'scan_status' => ScanStatus::class,
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (MediaAsset $asset): void {
            if (! $asset->isDirty('storage_key') || blank($asset->storage_key)) {
                return;
            }

            $disk = Storage::disk($asset->disk);

            if (! $disk->exists($asset->storage_key)) {
                return;
            }

            $asset->mime ??= $disk->mimeType($asset->storage_key) ?: null;
            $asset->size_bytes = $disk->size($asset->storage_key) ?: 0;
            $asset->checksum = hash_file('sha256', $disk->path($asset->storage_key)) ?: null;

            if (in_array($asset->mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                $dimensions = @getimagesize($disk->path($asset->storage_key));

                if (is_array($dimensions)) {
                    $asset->width = $dimensions[0];
                    $asset->height = $dimensions[1];
                }
            }
        });
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function isPublic(): bool
    {
        return $this->visibility === MediaVisibility::Public
            && $this->scan_status !== ScanStatus::Quarantined;
    }

    public function url(): ?string
    {
        if (blank($this->storage_key) || ! $this->isPublic()) {
            return null;
        }

        return Storage::disk($this->disk)->url($this->storage_key);
    }

    public function webpUrl(): ?string
    {
        if (blank($this->storage_key) || ! $this->isPublic()) {
            return null;
        }

        $path = preg_replace('/\.[^.]+$/', '.webp', $this->storage_key);

        return Storage::disk($this->disk)->exists($path)
            ? Storage::disk($this->disk)->url($path)
            : null;
    }

    public function imageUrl(): ?string
    {
        return $this->webpUrl() ?? $this->url();
    }

    /**
     * Responsive source set when a 900px WebP variant exists.
     */
    public function webpSrcset(): ?string
    {
        $large = $this->webpUrl();

        if (blank($large) || blank($this->width)) {
            return null;
        }

        $webpPath = preg_replace('/\.[^.]+$/', '.webp', $this->storage_key);
        $smallPath = preg_replace('/\.webp$/', '-900.webp', $webpPath);

        if (! Storage::disk($this->disk)->exists($smallPath)) {
            return null;
        }

        return Storage::disk($this->disk)->url($smallPath)." 900w, {$large} {$this->width}w";
    }
}
