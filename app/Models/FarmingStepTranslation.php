<?php

namespace App\Models;

use App\ContentStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['step_id', 'locale', 'title', 'description', 'status'])]
class FarmingStepTranslation extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'status' => ContentStatus::class,
        ];
    }

    /**
     * @return BelongsTo<FarmingStep, $this>
     */
    public function step(): BelongsTo
    {
        return $this->belongsTo(FarmingStep::class, 'step_id');
    }
}
