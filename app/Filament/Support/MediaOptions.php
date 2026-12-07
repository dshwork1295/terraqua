<?php

namespace App\Filament\Support;

use App\MediaVisibility;
use App\Models\MediaAsset;

final class MediaOptions
{
    /**
     * @return array<string, string>
     */
    public static function public(): array
    {
        return MediaAsset::query()
            ->where('visibility', MediaVisibility::Public)
            ->orderBy('alt')
            ->get()
            ->mapWithKeys(fn (MediaAsset $asset): array => [
                $asset->id => $asset->alt ?: basename($asset->storage_key),
            ])
            ->all();
    }
}
