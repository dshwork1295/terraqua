<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['slug', 'name_id', 'name_en'])]
class NewsTag extends Model
{
    use HasUuids;

    /**
     * @return BelongsToMany<NewsArticle, $this>
     */
    public function articles(): BelongsToMany
    {
        return $this->belongsToMany(NewsArticle::class, 'news_article_tag', 'tag_id', 'article_id');
    }

    public function nameFor(string $locale): string
    {
        return $locale === 'en' ? ($this->name_en ?: $this->name_id) : $this->name_id;
    }
}
