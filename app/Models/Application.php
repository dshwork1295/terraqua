<?php

namespace App\Models;

use App\ApplicationStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'vacancy_id', 'reference', 'full_name', 'email', 'phone', 'domicile', 'experience',
    'cv_asset_id', 'cover_letter', 'status', 'privacy_version', 'consent_at', 'received_at',
])]
class Application extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'status' => ApplicationStatus::class,
            'consent_at' => 'datetime',
            'received_at' => 'datetime',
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
     * @return BelongsTo<MediaAsset, $this>
     */
    /**
     * @return MorphMany<ServiceAttachment, $this>
     */
    public function attachments(): MorphMany
    {
        return $this->morphMany(ServiceAttachment::class, 'entity');
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'cv_asset_id');
    }

    /**
     * @return HasMany<ApplicationEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(ApplicationEvent::class)->orderBy('created_at');
    }
}
