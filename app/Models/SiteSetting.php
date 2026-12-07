<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['site_name', 'logo_id', 'default_locale', 'contacts', 'social_links', 'footer', 'seo_defaults'])]
class SiteSetting extends Model
{
    use HasUuids;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'contacts' => 'array',
            'social_links' => 'array',
            'footer' => 'array',
            'seo_defaults' => 'array',
        ];
    }

    public static function current(): self
    {
        return static::query()->firstOrCreate([], [
            'site_name' => 'Terraqua',
            'default_locale' => 'id',
        ]);
    }

    /**
     * @return BelongsTo<MediaAsset, $this>
     */
    public function logo(): BelongsTo
    {
        return $this->belongsTo(MediaAsset::class, 'logo_id');
    }

    public function contact(string $key): ?string
    {
        $value = data_get($this->contacts ?? [], $key);

        return filled($value) ? (string) $value : null;
    }

    public function socialLink(string $key): ?string
    {
        $value = data_get($this->social_links ?? [], $key);

        return filled($value) ? (string) $value : null;
    }

    public function footerText(string $key): ?string
    {
        $value = data_get($this->footer ?? [], $key);

        return filled($value) ? (string) $value : null;
    }

    public function seoDefault(string $key): ?string
    {
        $value = data_get($this->seo_defaults ?? [], $key);

        return filled($value) ? (string) $value : null;
    }
}
