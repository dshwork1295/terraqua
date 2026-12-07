<?php

namespace Database\Factories;

use App\MediaVisibility;
use App\Models\MediaAsset;
use App\ScanStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MediaAsset>
 */
class MediaAssetFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'disk' => 'public',
            'storage_key' => 'media/'.fake()->uuid().'.jpg',
            'mime' => 'image/jpeg',
            'size_bytes' => fake()->numberBetween(10_000, 2_000_000),
            'alt' => fake()->sentence(4),
            'caption' => null,
            'visibility' => MediaVisibility::Public,
            'scan_status' => ScanStatus::Clean,
            'checksum' => hash('sha256', fake()->uuid()),
            'uploaded_by' => null,
        ];
    }

    /**
     * Indicate that the media is private.
     */
    public function private(): static
    {
        return $this->state(fn (array $attributes) => [
            'visibility' => MediaVisibility::Private,
        ]);
    }
}
