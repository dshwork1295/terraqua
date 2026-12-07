<?php

namespace Database\Factories;

use App\ContentStatus;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GalleryItem>
 */
class GalleryItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'media_id' => MediaAsset::factory(),
            'video_url' => null,
            'caption' => fake()->sentence(5),
            'sort_order' => fake()->numberBetween(0, 20),
            'status' => ContentStatus::Published,
        ];
    }
}
