<?php

namespace App\Models;

use App\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['article_id', 'locale', 'slug', 'title', 'excerpt', 'content', 'meta_title', 'meta_description', 'status', 'scheduled_at'])]
class NewsTranslation extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
            'scheduled_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<NewsArticle, $this>
     */
    public function article(): BelongsTo
    {
        return $this->belongsTo(NewsArticle::class, 'article_id');
    }

    /**
     * @param  Builder<NewsTranslation>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where($query->qualifyColumn('status'), ContentStatus::Published);
    }
}
