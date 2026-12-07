<?php

namespace App\Models;

use App\InquiryStatus;
use App\PartnershipType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'reference', 'name', 'company', 'email', 'phone', 'partnership_type', 'product_id',
    'requirements', 'message', 'status', 'assigned_to', 'admin_note', 'privacy_version',
    'consent_at', 'idempotency_key',
])]
class Inquiry extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'partnership_type' => PartnershipType::class,
            'status' => InquiryStatus::class,
            'consent_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * @return MorphMany<ServiceAttachment, $this>
     */
    public function attachments(): MorphMany
    {
        return $this->morphMany(ServiceAttachment::class, 'entity');
    }
}
