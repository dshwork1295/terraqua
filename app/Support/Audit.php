<?php

namespace App\Support;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

final class Audit
{
    public static function log(string $action, ?Model $entity = null, ?string $summary = null): void
    {
        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => $action,
            'entity_type' => $entity ? $entity::class : null,
            'entity_id' => $entity?->getKey(),
            'summary' => $summary,
            'request_id' => (string) Str::uuid(),
        ]);
    }
}
