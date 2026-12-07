<?php

namespace Tests\Unit;

use App\Support\Link;
use PHPUnit\Framework\TestCase;

class LinkTest extends TestCase
{
    public function test_internal_paths_are_allowed(): void
    {
        $this->assertSame('/operations', Link::url('/operations'));
    }

    public function test_safe_absolute_urls_are_allowed(): void
    {
        $this->assertSame('https://example.com', Link::url('https://example.com'));
        $this->assertSame('mailto:halo@example.com', Link::url('mailto:halo@example.com'));
        $this->assertSame('tel:+6281200000000', Link::url('tel:+6281200000000'));
    }

    public function test_unsafe_schemes_fall_back(): void
    {
        $this->assertNull(Link::url('javascript:alert(1)'));
        $this->assertNull(Link::url('//evil.example.com'));
        $this->assertSame('/contact', Link::url('javascript:alert(1)', '/contact'));
    }
}
