<?php

namespace App\Models;

use App\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'vacancy_id', 'locale', 'slug', 'title', 'summary', 'qualifications',
    'responsibilities', 'instructions', 'meta_title', 'meta_description', 'status',
])]
class VacancyTranslation extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
        ];
    }

    /**
     * @return BelongsTo<Vacancy, $this>
     */
    public function vacancy(): BelongsTo
    {
        return $this->belongsTo(Vacancy::class);
    }

    /**
     * @param  Builder<VacancyTranslation>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ContentStatus::Published);
    }
}
