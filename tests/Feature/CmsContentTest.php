<?php

namespace Tests\Feature;

use App\ContentStatus;
use App\Filament\Resources\PageTranslations\Pages\ListPageTranslations;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Tests\TestCase;

class CmsContentTest extends TestCase
{
    use RefreshDatabase;

    private function mfaUser(bool $admin = false): User
    {
        $user = $admin ? User::factory()->admin()->create() : User::factory()->publikasi()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        return $user;
    }

    public function test_publikasi_can_open_content_resources(): void
    {
        $user = $this->mfaUser();

        $this->actingAs($user)->get('/admin/page-translations')->assertOk();
        $this->actingAs($user)->get('/admin/media-assets')->assertOk();
        $this->actingAs($user)->get('/admin/gallery-items')->assertOk();
    }

    public function test_publikasi_can_edit_a_page_with_block_form(): void
    {
        $user = $this->mfaUser();
        $page = Page::factory()->create(['page_key' => 'home', 'template' => 'home']);
        $translation = PageTranslation::factory()->for($page)->create();

        $this->actingAs($user)
            ->get("/admin/page-translations/{$translation->id}/edit")
            ->assertOk();
    }

    public function test_publikasi_is_denied_accounts_and_settings(): void
    {
        $user = $this->mfaUser();

        $this->actingAs($user)->get('/admin/users')->assertForbidden();
        $this->actingAs($user)->get('/admin/manage-site-settings')->assertForbidden();
    }

    public function test_admin_can_open_accounts_and_settings(): void
    {
        $user = $this->mfaUser(admin: true);

        $this->actingAs($user)->get('/admin/users')->assertOk();
        $this->actingAs($user)->get('/admin/manage-site-settings')->assertOk();
    }

    public function test_publikasi_only_lists_public_media(): void
    {
        $user = $this->mfaUser();
        MediaAsset::factory()->create(['alt' => 'Media publik']);
        MediaAsset::factory()->private()->create(['alt' => 'Media privat']);

        $this->actingAs($user)->get('/admin/media-assets')
            ->assertOk()
            ->assertSee('Media publik')
            ->assertDontSee('Media privat');
    }

    public function test_publishing_a_page_updates_page_and_translation_status(): void
    {
        $user = $this->mfaUser();
        $page = Page::factory()->create(['page_key' => 'about', 'template' => 'about']);
        $translation = PageTranslation::factory()->for($page)->create(['status' => ContentStatus::Draft]);

        Livewire::actingAs($user)
            ->test(ListPageTranslations::class)
            ->callTableAction('publish', $translation);

        $this->assertDatabaseHas('page_translations', [
            'id' => $translation->id,
            'status' => ContentStatus::Published->value,
        ]);
        $this->assertDatabaseHas('pages', [
            'id' => $page->id,
            'status' => ContentStatus::Published->value,
        ]);
        $this->assertNotNull($page->fresh()->published_at);
    }

    public function test_publikasi_can_open_media_upload_form(): void
    {
        $user = $this->mfaUser();

        $this->actingAs($user)->get('/admin/media-assets/create')->assertOk();
    }

    public function test_publikasi_cannot_update_settings_or_accounts_at_policy_level(): void
    {
        $publikasi = $this->mfaUser();
        $admin = User::factory()->admin()->create();

        $this->assertTrue(Gate::forUser($publikasi)->denies('update', SiteSetting::current()));
        $this->assertTrue(Gate::forUser($publikasi)->denies('update', $admin));
        $this->assertTrue(Gate::forUser($admin)->allows('update', SiteSetting::current()));
    }

    public function test_gallery_items_belong_to_a_public_media_asset(): void
    {
        $item = GalleryItem::factory()->create();

        $this->assertInstanceOf(MediaAsset::class, $item->media);
        $this->assertSame(ContentStatus::Published, $item->status);
    }
}
