<?php

namespace Tests\Feature;

use App\ContentStatus;
use App\Models\PageTranslation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class PreviewAndSeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_preview_requires_a_valid_signature(): void
    {
        $translation = $this->aboutTranslation();
        $translation->update(['status' => ContentStatus::Draft]);

        $this->get(route('preview.pages.show', $translation))->assertForbidden();
        $this->get(route('about'))->assertNotFound();
    }

    public function test_signed_preview_renders_draft_content_privately(): void
    {
        $translation = $this->aboutTranslation();
        $translation->update(['status' => ContentStatus::Draft]);

        $url = URL::temporarySignedRoute(
            'preview.pages.show',
            now()->addMinutes(30),
            ['translation' => $translation->id],
        );

        $this->get($url)
            ->assertOk()
            ->assertSee('Tentang Kami')
            ->assertSee('noindex, nofollow', false)
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    }

    public function test_expired_preview_signature_is_rejected(): void
    {
        $translation = $this->aboutTranslation();

        $url = URL::temporarySignedRoute(
            'preview.pages.show',
            now()->subMinute(),
            ['translation' => $translation->id],
        );

        $this->get($url)->assertForbidden();
    }

    public function test_sitemap_lists_only_published_pages(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->assertSee(route('about'))
            ->assertSee(route('contact'))
            ->assertDontSee('/admin');

        $this->aboutTranslation()->update(['status' => ContentStatus::Draft]);

        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertDontSee(route('about'))
            ->assertSee(route('contact'));
    }

    public function test_robots_points_to_the_sitemap(): void
    {
        $this->get('/robots.txt')
            ->assertOk()
            ->assertSee('Sitemap: '.url('/sitemap.xml'))
            ->assertSee('Disallow: /');
    }

    public function test_public_responses_include_security_headers(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    private function aboutTranslation(): PageTranslation
    {
        return PageTranslation::query()
            ->whereHas('page', fn ($query) => $query->where('page_key', 'about'))
            ->firstOrFail();
    }
}
