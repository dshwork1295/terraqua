<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['slug', 'name_id', 'name_en', 'sort_order'])]
class NewsCategory extends Model
{
    use HasUuids;

    /**
     * @return HasMany<NewsArticle, $this>
     */
    public function articles(): HasMany
    {
        return $this->hasMany(NewsArticle::class, 'category_id');
    }

    public function nameFor(string $locale): string
    {
        return $locale === 'en' ? ($this->name_en ?: $this->name_id) : $this->name_id;
    }
}
