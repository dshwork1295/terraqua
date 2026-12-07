<?php

namespace App\Models;

use App\ComplaintStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'ticket_number', 'access_token_hash', 'category', 'location', 'occurred_on', 'description',
    'anonymous', 'name', 'email', 'phone', 'status', 'assignee_id', 'first_response_due_at',
    'resolution_due_at', 'closed_at', 'privacy_version', 'consent_at',
])]
class Complaint extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'occurred_on' => 'date',
            'anonymous' => 'boolean',
            'status' => ComplaintStatus::class,
            'first_response_due_at' => 'datetime',
            'resolution_due_at' => 'datetime',
            'closed_at' => 'datetime',
            'consent_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<ComplaintEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(ComplaintEvent::class)->orderBy('created_at');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    /**
     * @return MorphMany<ServiceAttachment, $this>
     */
    public function attachments(): MorphMany
    {
        return $this->morphMany(ServiceAttachment::class, 'entity');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function isOverdue(): bool
    {
        return $this->resolution_due_at !== null
            && $this->closed_at === null
            && $this->resolution_due_at->isPast();
    }
}
