<?php

namespace Tests\Feature;

use App\ContentStatus;
use App\Filament\Pages\ManageSiteSettings;
use App\Filament\Resources\PageTranslations\Pages\EditPageTranslation;
use App\Filament\Resources\PageTranslations\Pages\ListPageTranslations;
use App\MediaVisibility;
use App\Models\ContentRevision;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\SiteSetting;
use App\Models\User;
use App\RevisionStatus;
use App\ScanStatus;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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

    public function test_admin_can_save_site_settings(): void
    {
        $user = $this->mfaUser(admin: true);

        Livewire::actingAs($user)
            ->test(ManageSiteSettings::class)
            ->fillForm([
                'site_name' => 'Terraqua',
                'default_locale' => 'id',
                'contacts' => [
                    'email' => 'halo@terraqua.test',
                    'phone' => '+62 812 0000 0000',
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('halo@terraqua.test', SiteSetting::current()->contact('email'));
        $this->assertSame('+62 812 0000 0000', SiteSetting::current()->contact('phone'));
    }

    public function test_publikasi_can_save_page_blocks(): void
    {
        $this->seed();

        $user = $this->mfaUser();
        $translation = PageTranslation::query()
            ->where('locale', 'id')
            ->whereHas('page', fn ($query) => $query->where('page_key', 'about'))
            ->firstOrFail();

        Livewire::actingAs($user)
            ->test(EditPageTranslation::class, ['record' => $translation->getRouteKey()])
            ->fillForm([
                'title' => 'Tentang Kami',
                'slug' => 'about',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Tentang Kami',
                        'intro' => 'Pengantar baru dari Publikasi.',
                    ],
                ],
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame(
            'PT Terraqua Alam Nusantara berdiri pada 2022 dan menjalankan budidaya udang di Membalong, Pulau Belitung.',
            $translation->fresh()->block('hero', 'intro'),
        );

        $revision = ContentRevision::query()->firstOrFail();

        $this->assertSame(RevisionStatus::Review, $revision->status);
        $this->assertSame('Pengantar baru dari Publikasi.', $revision->content_snapshot['blocks']['hero']['intro']);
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

    public function test_media_metadata_is_recorded_when_a_file_is_uploaded(): void
    {
        Storage::fake('public');

        $path = UploadedFile::fake()->image('tambak.jpg', 800, 600)->store('media', 'public');

        $asset = MediaAsset::create([
            'disk' => 'public',
            'storage_key' => $path,
            'alt' => 'Tambak udang',
            'visibility' => MediaVisibility::Public,
            'scan_status' => ScanStatus::Clean,
        ]);

        $this->assertSame(800, $asset->width);
        $this->assertSame(600, $asset->height);
        $this->assertSame('image/jpeg', $asset->mime);
        $this->assertGreaterThan(0, $asset->size_bytes);
        $this->assertNotNull($asset->checksum);
    }

    public function test_private_media_has_no_public_url(): void
    {
        $asset = MediaAsset::factory()->private()->create();

        $this->assertNull($asset->url());
    }

    public function test_block_content_is_escaped_on_public_pages(): void
    {
        $this->seed();

        $translation = PageTranslation::query()
            ->where('locale', 'id')
            ->whereHas('page', fn ($query) => $query->where('page_key', 'about'))
            ->firstOrFail();

        $blocks = $translation->blocks;
        $blocks['story']['body'] = '<script>alert(1)</script>';
        $translation->update(['blocks' => $blocks]);

        $this->get('/id/about')
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
