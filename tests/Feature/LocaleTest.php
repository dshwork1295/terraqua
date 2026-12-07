<?php

namespace Tests\Feature;

use App\ContentStatus;
use App\Models\PageTranslation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_the_root_redirects_to_the_default_locale(): void
    {
        $this->get('/')->assertRedirect('/id');
    }

    public function test_english_pages_render_with_the_english_locale(): void
    {
        $this->get('/en/about')
            ->assertOk()
            ->assertSee('About Us')
            ->assertSee('lang="en"', false)
            ->assertSee('PT Terraqua Alam Nusantara was founded in 2022');
    }

    public function test_language_switcher_and_hreflang_point_to_the_equivalent_page(): void
    {
        $this->get('/id/about')
            ->assertOk()
            ->assertSee('href="'.route('about', ['locale' => 'en']).'"', false)
            ->assertSee('hreflang="id"', false)
            ->assertSee('hreflang="en"', false);

        $this->get('/en/about')
            ->assertOk()
            ->assertSee('href="'.route('about', ['locale' => 'id']).'"', false);
    }

    public function test_unpublished_translations_are_private(): void
    {
        PageTranslation::query()
            ->where('locale', 'en')
            ->whereHas('page', fn ($query) => $query->where('page_key', 'about'))
            ->update(['status' => ContentStatus::Draft]);

        $this->get('/en/about')->assertNotFound();

        $this->get('/id/about')
            ->assertOk()
            ->assertSee('href="'.route('home', ['locale' => 'en']).'"', false);
    }

    public function test_unknown_locales_are_not_found(): void
    {
        $this->get('/fr/about')->assertNotFound();
    }

    public function test_sitemap_includes_both_locales(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('about', ['locale' => 'id']))
            ->assertSee(route('about', ['locale' => 'en']))
            ->assertSee(route('privacy', ['locale' => 'en']));
    }

    public function test_english_privacy_page_is_available(): void
    {
        $this->get('/en/privacy')
            ->assertOk()
            ->assertSee('Privacy Policy')
            ->assertSee('Data we process');
    }
}
