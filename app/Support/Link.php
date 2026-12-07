<?php

namespace App\Support;

class Link
{
    /**
     * Return a safe URL for editorial links.
     *
     * Allows internal paths starting with a single slash and absolute
     * http, https, mailto, and tel URLs. Everything else falls back.
     */
    public static function url(?string $value, ?string $fallback = null): ?string
    {
        if (blank($value)) {
            return $fallback;
        }

        $value = trim($value);

        if (str_starts_with($value, '/') && ! str_starts_with($value, '//')) {
            return $value;
        }

        if (preg_match('/^(?:mailto|tel):[^\s]+$/i', $value) === 1) {
            return $value;
        }

        if (! filter_var($value, FILTER_VALIDATE_URL)) {
            return $fallback;
        }

        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));

        return in_array($scheme, ['http', 'https'], true)
            ? $value
            : $fallback;
    }
}
