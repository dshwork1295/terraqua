<?php

namespace Tests\Feature;

use App\ContentStatus;
use App\Models\NewsArticle;
use App\Models\NewsTranslation;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class P1ContentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_products_list_and_detail_show_published_content(): void
    {
        $this->get('/id/business/products')
            ->assertOk()
            ->assertSee('Udang Budidaya — Size 50')
            ->assertSee('Udang Budidaya — Size 30');

        $this->get('/id/business/products/udang-size-50')
            ->assertOk()
            ->assertSee('Udang Budidaya — Size 50')
            ->assertSee('Spesifikasi');
    }

    public function test_draft_products_are_hidden(): void
    {
        Product::query()->whereHas('translations', fn ($query) => $query->where('slug', 'udang-size-50'))->update([
            'status' => ContentStatus::Draft,
        ]);

        $this->get('/id/business/products')->assertOk()->assertDontSee('Udang Budidaya — Size 50');
        $this->get('/id/business/products/udang-size-50')->assertNotFound();
    }

    public function test_news_supports_search_category_and_year_filters(): void
    {
        $this->get('/id/media/news')
            ->assertOk()
            ->assertSee('Profil perusahaan 2026 diterbitkan')
            ->assertSee('Pengelolaan air di tambak Membalong');

        $this->get('/id/media/news?q=reservoir')
            ->assertOk()
            ->assertSee('Pengelolaan air di tambak Membalong')
            ->assertDontSee('Profil perusahaan 2026 diterbitkan');

        $this->get('/id/media/news?category=company')
            ->assertOk()
            ->assertSee('Profil perusahaan 2026 diterbitkan')
            ->assertDontSee('Pengelolaan air di tambak Membalong');

        $this->get('/id/media/news?year='.now()->year)
            ->assertOk()
            ->assertSee('Profil perusahaan 2026 diterbitkan');
    }

    public function test_draft_news_translations_are_private(): void
    {
        NewsTranslation::query()->where('slug', 'profil-perusahaan-2026')->update(['status' => ContentStatus::Draft]);

        $this->get('/id/media/news')->assertOk()->assertDontSee('Profil perusahaan 2026 diterbitkan');
        $this->get('/id/media/news/profil-perusahaan-2026')->assertNotFound();
    }

    public function test_news_detail_shows_official_badge_and_related_articles(): void
    {
        $official = NewsArticle::query()->where('is_official', true)->firstOrFail();

        $this->get('/id/media/news/'.$official->translations()->where('locale', 'id')->value('slug'))
            ->assertOk()
            ->assertSee('Pengumuman resmi');

        $this->get('/id/media/news/pengelolaan-air-tambak')
            ->assertOk()
            ->assertSee('Berita terkait');
    }

    public function test_gallery_can_be_filtered_by_album(): void
    {
        $this->get('/id/gallery?album=panen')
            ->assertOk()
            ->assertSee('Udang hasil budidaya Terraqua')
            ->assertDontSee('Denah blok tambak A–F di Membalong');
    }

    public function test_farming_steps_are_rendered_in_configured_order(): void
    {
        $this->get('/id/operations')
            ->assertOk()
            ->assertSeeInOrder([
                'Persiapan kolam',
                'Penebaran benur',
                'Pemeliharaan',
                'Panen',
            ]);
    }

    public function test_english_products_and_news_are_available(): void
    {
        $this->get('/en/business/products/shrimp-size-50')
            ->assertOk()
            ->assertSee('Farmed Shrimp — Size 50');

        $this->get('/en/media/news/2026-company-profile')
            ->assertOk()
            ->assertSee('2026 company profile published');
    }

    public function test_admin_can_open_the_new_content_resources(): void
    {
        $user = User::factory()->admin()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        foreach (['/admin/products', '/admin/news-articles', '/admin/news-categories', '/admin/news-tags', '/admin/gallery-albums', '/admin/farming-steps'] as $uri) {
            $this->actingAs($user)->get($uri)->assertOk();
        }
    }
}
