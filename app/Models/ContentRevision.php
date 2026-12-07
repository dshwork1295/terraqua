<?php

namespace App\Models;

use App\RevisionStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'entity_type', 'entity_id', 'locale', 'revision_number', 'content_snapshot',
    'status', 'submitted_by', 'reviewed_by', 'decision_at', 'note',
])]
class ContentRevision extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'content_snapshot' => 'array',
            'status' => RevisionStatus::class,
            'decision_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
