<?php

namespace App\Models;

use App\ContentStatus;
use Database\Factories\PageTranslationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['page_id', 'locale', 'title', 'slug', 'blocks', 'meta_title', 'meta_description', 'og_media_id', 'status'])]
class PageTranslation extends Model
{
    /** @use HasFactory<PageTranslationFactory> */
    use HasFactory, HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'blocks' => 'array',
            'status' => ContentStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Page, $this>
     */
    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function ogMedia(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'og_media_id');
    }

    /**
     * @param  Builder<PageTranslation>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ContentStatus::Published);
    }

    /**
     * @return array<string, mixed>
     */
    public function section(string $section): array
    {
        $value = data_get($this->blocks ?? [], $section, []);

        return is_array($value) ? $value : [];
    }

    public function block(string $section, string $key, mixed $default = null): mixed
    {
        $value = data_get($this->blocks ?? [], "{$section}.{$key}");

        return filled($value) ? $value : $default;
    }
}
