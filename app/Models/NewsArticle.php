<?php

namespace App\Models;

use App\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['author_id', 'cover_id', 'category_id', 'featured', 'is_official', 'published_at', 'status'])]
class NewsArticle extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'featured' => 'boolean',
            'is_official' => 'boolean',
            'published_at' => 'datetime',
            'status' => ContentStatus::class,
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function cover(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'cover_id');
    }

    /**
     * @return BelongsTo<NewsCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'category_id');
    }

    /**
     * @return HasMany<NewsTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(NewsTranslation::class, 'article_id');
    }

    /**
     * @return HasOne<NewsTranslation, $this>
     */
    public function translation(): HasOne
    {
        return $this->hasOne(NewsTranslation::class, 'article_id')->where('locale', app()->getLocale());
    }

    /**
     * @return BelongsToMany<NewsTag, $this>
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(NewsTag::class, 'news_article_tag', 'article_id', 'tag_id');
    }

    /**
     * @param  Builder<NewsArticle>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ContentStatus::Published)
            ->where(fn (Builder $inner) => $inner->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }
}
