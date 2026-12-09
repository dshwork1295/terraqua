<?php

namespace App\Models;

use App\VacancyStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['department', 'location', 'employment_type', 'open_at', 'close_at', 'status', 'created_by'])]
class Vacancy extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'open_at' => 'date',
            'close_at' => 'date',
            'status' => VacancyStatus::class,
        ];
    }

    /**
     * @return HasMany<VacancyTranslation, $this>
     */
    public function translations(): HasMany
    {
        return $this->hasMany(VacancyTranslation::class);
    }

    /**
     * @return HasOne<VacancyTranslation, $this>
     */
    public function translation(): HasOne
    {
        return $this->hasOne(VacancyTranslation::class)->where('locale', app()->getLocale());
    }

    /**
     * @return HasMany<Application, $this>
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @param  Builder<Vacancy>  $query
     */
    public function scopeOpen(Builder $query): void
    {
        $today = now()->setTimezone(config('app.display_timezone'))->toDateString();

        $query->where('status', VacancyStatus::Published)
            ->where(fn (Builder $inner) => $inner->whereNull('close_at')->orWhereDate('close_at', '>=', $today));
    }

    public function isOpen(): bool
    {
        return $this->status === VacancyStatus::Published
            && ($this->close_at === null || $this->close_at->toDateString() >= now()->setTimezone(config('app.display_timezone'))->toDateString());
    }
}
