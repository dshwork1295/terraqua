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

#[Fillable(['media_id', 'sort_order', 'status'])]
class FarmingStep extends Model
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
    public function media(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class);
    }

    /**
     * @return HasMany<FarmingStepTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(FarmingStepTranslation::class, 'step_id');
    }

    /**
     * @return HasOne<FarmingStepTranslation, $this>
     */
    public function translation(): HasOne
    {
        return $this->hasOne(FarmingStepTranslation::class, 'step_id')->where('locale', app()->getLocale());
    }

    /**
     * @param  Builder<FarmingStep>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ContentStatus::Published)->orderBy('sort_order');
    }
}
