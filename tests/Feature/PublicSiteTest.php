<?php

namespace Tests\Feature;

use App\ContentStatus;
use App\Models\GalleryItem;
use App\Models\PageTranslation;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_all_public_pages_render(): void
    {
        foreach (['/', '/about', '/operations', '/technology', '/sustainability', '/gallery', '/contact', '/privacy'] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_home_shows_approved_profile_facts_only(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Budidaya udang di Membalong, Belitung')
            ->assertSee('42 ha')
            ->assertSee('65')
            ->assertSee('Menurut company profile 2026')
            ->assertDontSee('2.4 Million')
            ->assertDontSee('2.000.000');
    }

    public function test_draft_pages_are_not_reachable(): void
    {
        PageTranslation::query()
            ->whereHas('page', fn ($query) => $query->where('page_key', 'about'))
            ->update(['status' => ContentStatus::Draft]);

        $this->get('/about')->assertNotFound();
    }

    public function test_unknown_pages_use_the_custom_404(): void
    {
        $this->get('/tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan');
    }

    public function test_contact_hides_channels_until_they_are_approved(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('Kanal kontak resmi belum tersedia')
            ->assertDontSee('wa.me');

        SiteSetting::current()->update([
            'contacts' => [
                'email' => 'halo@terraqua.test',
                'phone' => '+62 812 0000 0000',
                'whatsapp' => '+62 812 0000 0000',
            ],
        ]);

        $this->get('/contact')
            ->assertOk()
            ->assertSee('halo@terraqua.test')
            ->assertSee('wa.me')
            ->assertDontSee('Kanal kontak resmi belum tersedia');
    }

    public function test_mobile_menu_is_keyboard_ready(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('aria-controls="mobile-menu"', false)
            ->assertSee('aria-expanded="false"', false)
            ->assertSee('data-menu-close', false);
    }

    public function test_gallery_shows_an_empty_state_without_published_media(): void
    {
        GalleryItem::query()->delete();

        $this->get('/gallery')
            ->assertOk()
            ->assertSee('Belum ada foto terbit');
    }

    public function test_gallery_displays_seeded_company_photos(): void
    {
        $this->get('/gallery')
            ->assertOk()
            ->assertSee('Denah blok tambak A–F di Membalong')
            ->assertSee('data-lightbox', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('/storage/media/hero-tambak.jpg', false);
    }
}
