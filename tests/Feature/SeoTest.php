<?php

namespace Tests\Feature;

use App\Models\NewsTranslation;
use App\Models\ProductTranslation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_public_pages_include_favicons_open_graph_and_structured_data(): void
    {
        $this->get('/id')
            ->assertOk()
            ->assertSee('rel="icon"', false)
            ->assertSee('rel="apple-touch-icon"', false)
            ->assertSee('rel="manifest"', false)
            ->assertSee('property="og:image"', false)
            ->assertSee('name="twitter:image"', false)
            ->assertSee('"@type":"Organization"', false)
            ->assertSee('"@type":"WebSite"', false)
            ->assertSee('"@type":"WebPage"', false)
            ->assertSee('"@type":"SearchAction"', false)
            ->assertSee('<h1', false)
            ->assertSee('Budidaya udang di Membalong, Belitung');
    }

    public function test_product_and_news_pages_include_item_structured_data(): void
    {
        $product = ProductTranslation::query()->published()->where('locale', 'id')->firstOrFail();
        $article = NewsTranslation::query()->published()->where('locale', 'id')->firstOrFail();

        $this->get(route('products.show', ['locale' => 'id', 'product' => $product->slug]))
            ->assertOk()
            ->assertSee('"@type":"Product"', false);

        $this->get(route('news.show', ['locale' => 'id', 'article' => $article->slug]))
            ->assertOk()
            ->assertSee('"@type":"NewsArticle"', false);
    }

    public function test_filtered_news_pages_are_noindex(): void
    {
        $this->get('/id/media/news?q=terr')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, follow">', false);
    }

    public function test_root_redirects_permanently_to_the_default_locale(): void
    {
        $this->get('/')
            ->assertStatus(301)
            ->assertRedirect('/id');
    }

    public function test_sitemap_includes_index_pages_and_lastmod(): void
    {
        $this->get('/sitemap.xml')
            ->assertOk()
            ->assertSee(route('products.index', ['locale' => 'id']))
            ->assertSee(route('news.index', ['locale' => 'id']))
            ->assertSee(route('downloads.index', ['locale' => 'id']))
            ->assertSee(route('jobs.index', ['locale' => 'id']))
            ->assertSee('<lastmod>', false);
    }

    public function test_admin_login_includes_favicon_links(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('rel="icon"', false)
            ->assertSee('rel="apple-touch-icon"', false)
            ->assertSee('rel="manifest"', false);
    }
}
