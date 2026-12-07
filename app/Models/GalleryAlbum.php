<?php

namespace App\Models;

use App\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['cover_id', 'sort_order', 'status'])]
class GalleryAlbum extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'sort_order' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function cover(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'cover_id');
    }

    /**
     * @return HasMany<GalleryAlbumTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(GalleryAlbumTranslation::class, 'album_id');
    }

    /**
     * @return HasOne<GalleryAlbumTranslation, $this>
     */
    public function translation(): HasOne
    {
        return $this->hasOne(GalleryAlbumTranslation::class, 'album_id')->where('locale', app()->getLocale());
    }

    /**
     * @return HasMany<GalleryItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(GalleryItem::class, 'album_id')->orderBy('sort_order');
    }

    /**
     * @param  Builder<GalleryAlbum>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ContentStatus::Published);
    }
}
