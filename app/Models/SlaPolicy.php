<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['category', 'response_hours', 'resolution_hours', 'calendar', 'active', 'version'])]
class SlaPolicy extends Model
{
    use HasUuids;

    protected function casts(): array
    {
        return [
            'response_hours' => 'integer',
            'resolution_hours' => 'integer',
            'active' => 'boolean',
            'version' => 'integer',
        ];
    }
}
