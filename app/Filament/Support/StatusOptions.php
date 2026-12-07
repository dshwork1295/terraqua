<?php

namespace App\Filament\Support;

use App\ContentStatus;

final class StatusOptions
{
    /**
     * @return array<string, string>
     */
    public static function all(): array
    {
        return collect(ContentStatus::cases())
            ->mapWithKeys(fn (ContentStatus $status): array => [$status->value => $status->label()])
            ->all();
    }
}
