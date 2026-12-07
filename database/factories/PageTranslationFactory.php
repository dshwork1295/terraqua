<?php

namespace Database\Factories;

use App\ContentStatus;
use App\Models\Page;
use App\Models\PageTranslation;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PageTranslation>
 */
class PageTranslationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'page_id' => Page::factory(),
            'locale' => 'id',
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'blocks' => [],
            'meta_title' => null,
            'meta_description' => null,
            'og_media_id' => null,
            'status' => ContentStatus::Draft,
        ];
    }

    /**
     * Indicate that the translation is published.
     */
    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ContentStatus::Published,
        ]);
    }
}
