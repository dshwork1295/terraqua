<?php

namespace Tests\Feature;

use App\Models\Inquiry;
use App\Models\ProductTranslation;
use App\Models\SiteSetting;
use App\PartnershipType;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class P1ReleaseTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_map_falls_back_to_a_link_when_no_embed_is_approved(): void
    {
        SiteSetting::current()->update([
            'contacts' => [
                'map_url' => 'https://maps.example.com/terraqua',
                'map_embed_url' => null,
            ],
        ]);

        $this->get('/id/contact')
            ->assertOk()
            ->assertSee('https://maps.example.com/terraqua', false)
            ->assertDontSee('<iframe', false);
    }

    public function test_map_embed_renders_and_keeps_a_link_fallback(): void
    {
        SiteSetting::current()->update([
            'contacts' => [
                'map_url' => 'https://maps.example.com/terraqua',
                'map_embed_url' => 'https://maps.example.com/embed/terraqua',
            ],
        ]);

        $this->get('/id/contact')
            ->assertOk()
            ->assertSee('<iframe', false)
            ->assertSee('https://maps.example.com/terraqua', false);
    }

    public function test_product_to_inquiry_flow_works_end_to_end(): void
    {
        $productId = ProductTranslation::query()
            ->where('locale', 'id')
            ->where('slug', 'udang-size-50')
            ->value('product_id');

        $this->get('/id/business/products/udang-size-50')
            ->assertOk()
            ->assertSee(route('partnership', ['product' => 'udang-size-50']), false);

        $response = $this->post('/id/partnership', [
            'name' => 'Mitra Uji',
            'company' => 'PT Mitra Uji',
            'email' => 'mitra@example.com',
            'partnership_type' => PartnershipType::BuyerDistributor->value,
            'product_id' => $productId,
            'requirements' => 'Size 50, 1 ton',
            'message' => 'Kami ingin meminta penawaran untuk produk ini.',
            'privacy' => '1',
            'idempotency_key' => (string) Str::uuid(),
        ]);

        $inquiry = Inquiry::query()->firstOrFail();

        $response->assertRedirect(route('partnership.success', ['reference' => $inquiry->reference]));
        $this->assertSame($productId, $inquiry->product_id);
    }

    public function test_language_switching_and_p1_pages_still_work(): void
    {
        $this->get('/id/about')->assertOk()->assertSee('Tentang Kami');
        $this->get('/en/about')->assertOk()->assertSee('About Us');
        $this->get('/id/business/products')->assertOk();
        $this->get('/en/media/news')->assertOk();
        $this->get('/id/gallery?album=tambak')->assertOk();
    }
}
