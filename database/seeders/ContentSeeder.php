<?php

namespace Database\Seeders;

use App\ContentStatus;
use App\DocumentStatus;
use App\Models\Document;
use App\Models\FarmingStep;
use App\Models\GalleryAlbum;
use App\Models\GalleryAlbumTranslation;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use App\Models\NewsArticle;
use App\Models\NewsCategory;
use App\Models\NewsTag;
use App\Models\NewsTranslation;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\Product;
use App\Models\ProductTranslation;
use App\Models\SiteSetting;
use App\Models\SlaPolicy;
use App\Models\Vacancy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContentSeeder extends Seeder
{
    /**
     * Seed the seven pages with content that is safe to show in production.
     *
     * Editorial sections without approved copy stay hidden instead of being
     * published as drafts. Figures that PRD §1.3 asks to withhold are not
     * seeded.
     */
    public function run(): void
    {
        $settings = SiteSetting::current();
        $settings->update([
            'site_name' => 'Terraqua',
            'default_locale' => 'id',
            'contacts' => [
                'address' => null,
                'office_hours' => null,
                'email' => 'info@terraqua.id',
                'phone' => null,
                'whatsapp' => null,
                'map_url' => null,
                'map_embed_url' => null,
            ],
            'social_links' => [],
            'footer' => [
                'copyright' => null,
                'note' => null,
            ],
            'seo_defaults' => [
                'meta_title' => 'Terraqua — Budidaya Udang di Membalong, Belitung',
                'meta_description' => 'PT Terraqua Alam Nusantara mengelola tambak udang di Membalong, Pulau Belitung sejak 2022.',
            ],
        ]);

        foreach ($this->pages() as $key => $page) {
            $record = Page::updateOrCreate(
                ['page_key' => $key],
                [
                    'template' => $key,
                    'status' => ContentStatus::Published,
                    'published_at' => now(),
                ],
            );

            PageTranslation::updateOrCreate(
                ['page_id' => $record->id, 'locale' => 'id'],
                [
                    'title' => $page['title'],
                    'slug' => $page['slug'],
                    'blocks' => $page['blocks'],
                    'meta_title' => $page['meta_title'] ?? null,
                    'meta_description' => $page['meta_description'] ?? null,
                    'status' => ContentStatus::Published,
                ],
            );
        }

        foreach ($this->pagesEn() as $key => $page) {
            $record = Page::updateOrCreate(
                ['page_key' => $key],
                [
                    'template' => $key,
                    'status' => ContentStatus::Published,
                    'published_at' => now(),
                ],
            );

            PageTranslation::updateOrCreate(
                ['page_id' => $record->id, 'locale' => 'en'],
                [
                    'title' => $page['title'],
                    'slug' => $page['slug'],
                    'blocks' => $page['blocks'],
                    'meta_title' => $page['meta_title'] ?? null,
                    'meta_description' => $page['meta_description'] ?? null,
                    'status' => ContentStatus::Published,
                ],
            );
        }

        $media = $this->seedMedia();
        $this->assignImages($media);
        $this->seedGallery($media);
        $this->seedP1Content($media);
        $this->seedDocuments();
        $this->seedP2Content();
    }

    /**
     * @param  array<string, string>  $media
     */
    private function seedP1Content(array $media): void
    {
        $categories = [
            'company' => ['Perusahaan', 'Company'],
            'operations' => ['Operasional', 'Operations'],
            'environment' => ['Lingkungan', 'Environment'],
        ];

        foreach ($categories as $slug => [$nameId, $nameEn]) {
            NewsCategory::updateOrCreate(['slug' => $slug], ['name_id' => $nameId, 'name_en' => $nameEn]);
        }

        $tags = [
            'water' => ['Air', 'Water'],
            'harvest' => ['Panen', 'Harvest'],
        ];

        foreach ($tags as $slug => [$nameId, $nameEn]) {
            NewsTag::updateOrCreate(['slug' => $slug], ['name_id' => $nameId, 'name_en' => $nameEn]);
        }

        $this->seedProducts();
        $this->seedNews($media);
        $this->seedAlbums($media);
        $this->seedFarmingSteps();
    }

    private function seedProducts(): void
    {
        $products = [
            [
                'sort' => 1,
                'slug_id' => 'udang-size-50',
                'slug_en' => 'shrimp-size-50',
                'size' => 'Size 50',
                'name_id' => 'Udang Budidaya — Size 50',
                'name_en' => 'Farmed Shrimp — Size 50',
                'description_id' => 'Udang budidaya dari tambak Membalong dengan ukuran panen 50.',
                'description_en' => 'Farmed shrimp from the Membalong ponds at harvest size 50.',
                'meta_title_id' => 'Udang Vannamei Size 50 — Terraqua',
                'meta_title_en' => 'Vannamei Shrimp Size 50 — Terraqua',
                'meta_description_id' => 'Udang vannamei ukuran 50 dari tambak Terraqua di Membalong, Belitung. Spesifikasi dan ketersediaan dikonfirmasi saat permintaan.',
                'meta_description_en' => 'Vannamei shrimp size 50 from Terraqua ponds in Membalong, Belitung. Specifications and availability are confirmed on request.',
                'specs' => [
                    ['label' => 'Size', 'value' => '50'],
                    ['label' => 'Asal', 'value' => 'Membalong, Pulau Belitung'],
                ],
            ],
            [
                'sort' => 2,
                'slug_id' => 'udang-size-30',
                'slug_en' => 'shrimp-size-30',
                'size' => 'Size 30',
                'name_id' => 'Udang Budidaya — Size 30',
                'name_en' => 'Farmed Shrimp — Size 30',
                'description_id' => 'Hasil panen raya dengan ukuran 30.',
                'description_en' => 'Main harvest at size 30.',
                'meta_title_id' => 'Udang Vannamei Size 30 — Terraqua',
                'meta_title_en' => 'Vannamei Shrimp Size 30 — Terraqua',
                'meta_description_id' => 'Udang vannamei ukuran 30 dari panen raya tambak Terraqua di Membalong, Belitung. Hubungi tim kami untuk ketersediaan.',
                'meta_description_en' => 'Vannamei shrimp size 30 from the main harvest at Terraqua ponds in Membalong, Belitung. Contact our team for availability.',
                'specs' => [
                    ['label' => 'Size', 'value' => '30'],
                    ['label' => 'Asal', 'value' => 'Membalong, Pulau Belitung'],
                ],
            ],
            [
                'sort' => 3,
                'slug_id' => 'udang-size-20',
                'slug_en' => 'shrimp-size-20',
                'size' => 'Size 20',
                'name_id' => 'Udang Budidaya — Size 20',
                'name_en' => 'Farmed Shrimp — Size 20',
                'description_id' => 'Ukuran panen 20 untuk kebutuhan pengolahan. Ketersediaan mengikuti siklus budidaya.',
                'description_en' => 'Harvest size 20 for processing requirements. Availability follows the farming cycle.',
                'meta_title_id' => 'Udang Vannamei Size 20 — Terraqua',
                'meta_title_en' => 'Vannamei Shrimp Size 20 — Terraqua',
                'meta_description_id' => 'Udang vannamei ukuran 20 untuk kebutuhan pengolahan dari tambak Terraqua di Membalong, Belitung. Ketersediaan mengikuti siklus budidaya.',
                'meta_description_en' => 'Vannamei shrimp size 20 for processing from Terraqua ponds in Membalong, Belitung. Availability follows the farming cycle.',
                'specs' => [
                    ['label' => 'Size', 'value' => '20'],
                    ['label' => 'Asal', 'value' => 'Membalong, Pulau Belitung'],
                ],
            ],
        ];

        foreach ($products as $item) {
            $existing = ProductTranslation::query()->where('locale', 'id')->where('slug', $item['slug_id'])->first();
            $product = $existing?->product ?? Product::create([
                'origin' => 'Membalong, Pulau Belitung',
                'status' => ContentStatus::Published,
                'sort_order' => $item['sort'],
            ]);

            $product->update([
                'origin' => 'Membalong, Pulau Belitung',
                'status' => ContentStatus::Published,
                'sort_order' => $item['sort'],
            ]);

            $product->translations()->updateOrCreate(['locale' => 'id'], [
                'name' => $item['name_id'],
                'slug' => $item['slug_id'],
                'description' => $item['description_id'],
                'specifications' => $item['specs'],
                'size_note' => $item['size'],
                'meta_title' => $item['meta_title_id'],
                'meta_description' => $item['meta_description_id'],
                'status' => ContentStatus::Published,
            ]);

            $product->translations()->updateOrCreate(['locale' => 'en'], [
                'name' => $item['name_en'],
                'slug' => $item['slug_en'],
                'description' => $item['description_en'],
                'specifications' => $item['specs'],
                'size_note' => $item['size'],
                'meta_title' => $item['meta_title_en'],
                'meta_description' => $item['meta_description_en'],
                'status' => ContentStatus::Published,
            ]);
        }
    }

    /**
     * @param  array<string, string>  $media
     */
    private function seedNews(array $media): void
    {
        $articles = [
            [
                'slug_id' => 'profil-perusahaan-2026',
                'slug_en' => '2026-company-profile',
                'title_id' => 'Profil perusahaan 2026 diterbitkan',
                'title_en' => '2026 company profile published',
                'excerpt_id' => 'Ringkasan fasilitas, siklus budidaya, dan rencana pengembangan Terraqua.',
                'excerpt_en' => 'A summary of Terraqua facilities, farming cycle, and expansion plans.',
                'content_id' => "Company profile 2026 mencatat 42 hektare lahan dan 65 kolam produksi yang beroperasi saat profil disusun, dengan target 100 kolam pada 2026.\n\nDokumen ini menjadi acuan konten situs. Angka yang belum disahkan tetap ditahan sampai ada pembaruan dari tim operasional.",
                'content_en' => "The 2026 company profile records 42 hectares of land and 65 production ponds operating when the profile was compiled, with a target of 100 ponds in 2026.\n\nThis document is the reference for site content. Figures that are not yet approved remain withheld until the operations team provides an update.",
                'category' => 'company',
                'featured' => true,
                'official' => true,
                'days_ago' => 2,
                'cover' => 'hero-tambak.jpg',
                'tags' => [],
            ],
            [
                'slug_id' => 'pengelolaan-air-tambak',
                'slug_en' => 'pond-water-management',
                'title_id' => 'Pengelolaan air di tambak Membalong',
                'title_en' => 'Water management at the Membalong ponds',
                'excerpt_id' => 'Reservoir terpusat menampung dan menyaring air laut sebelum dialirkan ke kolam.',
                'excerpt_en' => 'A central reservoir stores and filters seawater before it flows into the ponds.',
                'content_id' => "Air laut ditampung di reservoir terpusat, disaring, lalu dialirkan ke kolam sesuai kebutuhan operasional.\n\nPemantauan kualitas air dilakukan selama siklus budidaya untuk menjaga kondisi kolam.",
                'content_en' => "Seawater is stored in a central reservoir, filtered, and then distributed to the ponds as operations require.\n\nWater quality is monitored throughout the farming cycle to keep pond conditions stable.",
                'category' => 'operations',
                'featured' => false,
                'official' => false,
                'days_ago' => 9,
                'cover' => 'kolam-reservoir.jpg',
                'tags' => ['water'],
            ],
            [
                'slug_id' => 'jadwal-panen-parsial',
                'slug_en' => 'partial-harvest-schedule',
                'title_id' => 'Panen parsial dan jadwal siklus',
                'title_en' => 'Partial harvests and the cycle schedule',
                'excerpt_id' => 'Ringkasan panen pada minggu 14, 18, dan 22 mengikuti profil perusahaan.',
                'excerpt_en' => 'A summary of harvests in weeks 14, 18, and 22 according to the company profile.',
                'content_id' => "Profil perusahaan menyebut panen parsial dan panen raya pada minggu 14, 18, dan 22. Rincian minggu 4–10 serta satuan ukuran masih menunggu konfirmasi tim operasional.\n\nInformasi ini bukan janji ketersediaan stok.",
                'content_en' => "The company profile mentions partial and main harvests in weeks 14, 18, and 22. Details for weeks 4–10 and size units await confirmation from the operations team.\n\nThis information is not a stock availability guarantee.",
                'category' => 'operations',
                'featured' => false,
                'official' => false,
                'days_ago' => 18,
                'cover' => 'udang-closeup.jpg',
                'tags' => ['harvest'],
            ],
        ];

        foreach ($articles as $item) {
            $existing = NewsTranslation::query()->where('locale', 'id')->where('slug', $item['slug_id'])->first();
            $article = $existing?->article ?? NewsArticle::create(['status' => ContentStatus::Published]);

            $article->update([
                'category_id' => NewsCategory::where('slug', $item['category'])->value('id'),
                'cover_id' => $media[$item['cover']] ?? null,
                'featured' => $item['featured'],
                'is_official' => $item['official'],
                'published_at' => now()->subDays($item['days_ago']),
                'status' => ContentStatus::Published,
            ]);

            $tagIds = NewsTag::query()->whereIn('slug', $item['tags'])->pluck('id');
            $article->tags()->sync($tagIds);

            $article->translations()->updateOrCreate(['locale' => 'id'], [
                'slug' => $item['slug_id'],
                'title' => $item['title_id'],
                'excerpt' => $item['excerpt_id'],
                'content' => $item['content_id'],
                'status' => ContentStatus::Published,
            ]);

            $article->translations()->updateOrCreate(['locale' => 'en'], [
                'slug' => $item['slug_en'],
                'title' => $item['title_en'],
                'excerpt' => $item['excerpt_en'],
                'content' => $item['content_en'],
                'status' => ContentStatus::Published,
            ]);
        }
    }

    /**
     * @param  array<string, string>  $media
     */
    private function seedAlbums(array $media): void
    {
        $albums = [
            [
                'slug_id' => 'tambak',
                'slug_en' => 'ponds',
                'title_id' => 'Tambak',
                'title_en' => 'Ponds',
                'description_id' => 'Kolam, blok, dan fasilitas tambak di Membalong.',
                'description_en' => 'Ponds, blocks, and facilities in Membalong.',
                'cover' => 'hero-tambak.jpg',
                'sort' => 1,
                'files' => ['hero-tambak.jpg', 'denah-tambak.jpg', 'kolam-aerator.jpg', 'kolam-reservoir.jpg', 'kolam-tandon.jpg', 'kolam-hijau.jpg'],
            ],
            [
                'slug_id' => 'panen',
                'slug_en' => 'harvest',
                'title_id' => 'Panen',
                'title_en' => 'Harvest',
                'description_id' => 'Dokumentasi udang dan hasil panen.',
                'description_en' => 'Shrimp and harvest documentation.',
                'cover' => 'udang-closeup.jpg',
                'sort' => 2,
                'files' => ['udang-closeup.jpg'],
            ],
        ];

        foreach ($albums as $item) {
            $existing = GalleryAlbumTranslation::query()->where('locale', 'id')->where('slug', $item['slug_id'])->first();
            $album = $existing?->album ?? GalleryAlbum::create(['status' => ContentStatus::Published]);

            $album->update([
                'cover_id' => $media[$item['cover']] ?? null,
                'sort_order' => $item['sort'],
                'status' => ContentStatus::Published,
            ]);

            $album->translations()->updateOrCreate(['locale' => 'id'], [
                'title' => $item['title_id'],
                'slug' => $item['slug_id'],
                'description' => $item['description_id'],
                'status' => ContentStatus::Published,
            ]);

            $album->translations()->updateOrCreate(['locale' => 'en'], [
                'title' => $item['title_en'],
                'slug' => $item['slug_en'],
                'description' => $item['description_en'],
                'status' => ContentStatus::Published,
            ]);

            GalleryItem::query()
                ->whereIn('media_id', array_values(array_intersect_key($media, array_flip($item['files']))))
                ->update(['album_id' => $album->id]);
        }
    }

    private function seedFarmingSteps(): void
    {
        $steps = [
            ['title_id' => 'Persiapan kolam', 'title_en' => 'Pond preparation', 'description_id' => 'Persiapan kolam pada minggu 1–2 sebelum penebaran benur.', 'description_en' => 'Pond preparation in weeks 1–2 before stocking post-larvae.'],
            ['title_id' => 'Penebaran benur', 'title_en' => 'Post-larva stocking', 'description_id' => 'Benur ditebar pada minggu 3 sesuai prosedur operasional.', 'description_en' => 'Post-larvae are stocked in week 3 according to operational procedures.'],
            ['title_id' => 'Pemeliharaan', 'title_en' => 'Grow-out', 'description_id' => 'Pemeliharaan pada minggu 11–22 dengan pemantauan kualitas air.', 'description_en' => 'Grow-out in weeks 11–22 with water-quality monitoring.'],
            ['title_id' => 'Panen', 'title_en' => 'Harvest', 'description_id' => 'Panen parsial dan panen raya pada minggu 14, 18, dan 22.', 'description_en' => 'Partial and main harvests in weeks 14, 18, and 22.'],
        ];

        foreach ($steps as $index => $step) {
            $record = FarmingStep::updateOrCreate(
                ['sort_order' => $index + 1],
                ['status' => ContentStatus::Published],
            );

            $record->translations()->updateOrCreate(['locale' => 'id'], [
                'title' => $step['title_id'],
                'description' => $step['description_id'],
                'status' => ContentStatus::Published,
            ]);

            $record->translations()->updateOrCreate(['locale' => 'en'], [
                'title' => $step['title_en'],
                'description' => $step['description_en'],
                'status' => ContentStatus::Published,
            ]);
        }
    }

    /**
     * Register the real photos extracted from the company profile PDF.
     *
     * Files are only used when present on disk, so tests and fresh installs
     * without the photos still work. Photos are real company documentation,
     * not stock imagery.
     *
     * @return array<string, string>
     */
    private function seedMedia(): array
    {
        $media = [];

        foreach ($this->photos() as $file => $info) {
            if (! Storage::disk('public')->exists("media/{$file}")) {
                continue;
            }

            $asset = MediaAsset::updateOrCreate(
                ['storage_key' => "media/{$file}"],
                [
                    'disk' => 'public',
                    'alt' => $info[0],
                    'caption' => $info[1],
                    'visibility' => 'public',
                    'scan_status' => 'clean',
                    'uploaded_by' => null,
                ],
            );

            $media[$file] = $asset->id;
        }

        return $media;
    }

    /**
     * @param  array<string, string>  $media
     */
    private function assignImages(array $media): void
    {
        $map = [
            'home' => ['hero' => 'hero-tambak.jpg', 'who_we_are' => 'udang-closeup.jpg', 'sustainability' => 'kolam-reservoir.jpg'],
            'about' => ['story' => 'kolam-hijau.jpg'],
            'operations' => ['overview' => 'denah-tambak.jpg'],
            'technology' => ['water' => 'kolam-reservoir.jpg'],
            'sustainability' => ['ipal' => 'kolam-hijau.jpg'],
        ];

        $facilityImages = [
            'kolam-tandon.jpg',
            'kolam-reservoir.jpg',
            'kolam-aerator.jpg',
            'udang-closeup.jpg',
            null,
        ];

        foreach ($map as $key => $sections) {
            $translations = PageTranslation::query()
                ->whereHas('page', fn ($query) => $query->where('page_key', $key))
                ->get();

            foreach ($translations as $translation) {
                $blocks = $translation->blocks;

                foreach ($sections as $section => $file) {
                    $blocks[$section]['image_id'] = $media[$file] ?? null;
                }

                if ($key === 'operations') {
                    foreach ($blocks['facilities']['items'] ?? [] as $index => $item) {
                        $file = $facilityImages[$index] ?? null;
                        $blocks['facilities']['items'][$index]['image_id'] = $file ? ($media[$file] ?? null) : null;
                    }
                }

                $translation->blocks = $blocks;
                $translation->og_media_id = $key === 'home' ? ($media['hero-tambak.jpg'] ?? null) : null;
                $translation->save();
            }
        }
    }

    /**
     * @param  array<string, string>  $media
     */
    private function seedGallery(array $media): void
    {
        $sort = 0;

        foreach (array_keys($this->photos()) as $file) {
            if (! isset($media[$file])) {
                continue;
            }

            GalleryItem::updateOrCreate(
                ['media_id' => $media[$file]],
                [
                    'caption' => $this->photos()[$file][1],
                    'caption_en' => $this->photoCaptionsEn()[$file] ?? null,
                    'sort_order' => ++$sort,
                    'status' => ContentStatus::Published,
                ],
            );
        }
    }

    private function seedP2Content(): void
    {
        foreach (['lingkungan', 'operasional', 'sosial', 'lainnya'] as $category) {
            SlaPolicy::updateOrCreate(
                ['category' => $category, 'version' => 1],
                [
                    'response_hours' => 24,
                    'resolution_hours' => 168,
                    'calendar' => 'service',
                    'active' => true,
                ],
            );
        }

        $vacancyStatus = app()->environment('production') ? 'draft' : 'published';

        $vacancy = Vacancy::updateOrCreate(
            ['department' => 'Operasional', 'location' => 'Membalong, Pulau Belitung'],
            [
                'employment_type' => 'Full-time',
                'open_at' => now()->subDays(3)->toDateString(),
                'close_at' => now()->addDays(27)->toDateString(),
                'status' => $vacancyStatus,
            ],
        );

        $vacancy->translations()->updateOrCreate(['locale' => 'id'], [
            'slug' => 'staff-operasional-tambak',
            'title' => 'Staff Operasional Tambak',
            'summary' => 'Mendukung operasional harian tambak di Membalong.',
            'responsibilities' => 'Memantau kondisi kolam dan fasilitas.
Membantu pencatatan operasional harian.
Menjalankan prosedur biosekuriti.',
            'qualifications' => 'Pengalaman di budidaya udang menjadi nilai tambah.
Bersedia ditempatkan di Membalong.
Teliti dan mampu bekerja dalam tim.',
            'instructions' => 'Kirim CV melalui formulir lamaran di halaman ini.',
            'meta_title' => 'Staff Operasional Tambak — Terraqua',
            'status' => $vacancyStatus,
        ]);

        $vacancy->translations()->updateOrCreate(['locale' => 'en'], [
            'slug' => 'pond-operations-staff',
            'title' => 'Pond Operations Staff',
            'summary' => 'Support daily pond operations in Membalong.',
            'responsibilities' => 'Monitor pond and facility conditions.
Support daily operations records.
Follow biosecurity procedures.',
            'qualifications' => 'Shrimp-farming experience is an advantage.
Willing to be based in Membalong.
Detail-oriented and a team player.',
            'instructions' => 'Submit your CV through the application form on this page.',
            'meta_title' => 'Pond Operations Staff — Terraqua',
            'status' => $vacancyStatus,
        ]);
    }

    private function seedDocuments(): void
    {
        if (! Storage::disk('local')->exists('documents/profil-ringkas.pdf')) {
            return;
        }

        Document::updateOrCreate(
            ['title' => 'Ringkasan profil perusahaan 2026'],
            [
                'category' => 'Profil perusahaan',
                'file_path' => 'documents/profil-ringkas.pdf',
                'original_name' => 'profil-ringkas.pdf',
                'version' => '1.0',
                'effective_date' => now()->toDateString(),
                'status' => DocumentStatus::Published,
                'approved_by' => null,
                'approved_at' => now(),
                'published_at' => now(),
            ],
        );
    }

    /**
     * @return array<string, string>
     */
    private function photoCaptionsEn(): array
    {
        return [
            'hero-tambak.jpg' => 'Terraqua ponds from above',
            'denah-tambak.jpg' => 'Layout of blocks A–F in Membalong',
            'kolam-aerator.jpg' => 'Pond with aerators',
            'kolam-reservoir.jpg' => 'Reservoir for seawater filtration',
            'kolam-tandon.jpg' => 'Holding pond with the sea in the background',
            'udang-closeup.jpg' => 'Shrimp underwater',
            'kolam-hijau.jpg' => 'Ponds from above',
        ];
    }

    /**
     * English translations for the P1 locale. Copy marked [Sample] is pending
     * approval; approved facts follow PRD §1.3.
     *
     * @return array<string, array<string, mixed>>
     */
    private function pagesEn(): array
    {
        return [
            'home' => [
                'title' => 'Home',
                'slug' => 'home',
                'meta_title' => 'Terraqua — Shrimp Farming in Membalong, Belitung',
                'meta_description' => 'PT Terraqua Alam Nusantara has operated shrimp ponds in Membalong, Belitung Island since 2022, with 42 hectares and 65 production ponds.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Shrimp farming in Membalong, Belitung',
                        'summary' => 'PT Terraqua Alam Nusantara has managed shrimp ponds on Belitung Island since 2022, supported by water management and on-site facilities.',
                        'image_id' => null,
                        'primary_cta_label' => 'Explore Operations',
                        'primary_cta_url' => '/operations',
                        'secondary_cta_label' => 'Contact Us',
                        'secondary_cta_url' => '/contact',
                    ],
                    'facts' => [
                        'visible' => true,
                        'heading' => 'Terraqua at a glance',
                        'note' => 'According to the 2026 company profile.',
                        'items' => [
                            ['value' => '2022', 'label' => 'Year founded'],
                            ['value' => 'Membalong', 'label' => 'Pond location, Belitung Island'],
                            ['value' => '42 ha', 'label' => 'Land area'],
                            ['value' => '65', 'label' => 'Ponds operating when the profile was compiled'],
                        ],
                    ],
                    'who_we_are' => [
                        'visible' => true,
                        'heading' => 'Shrimp farming with measured management',
                        'body' => 'PT Terraqua Alam Nusantara has managed shrimp ponds on Belitung Island since 2022, with water management and supporting facilities in the pond area.',
                        'image_id' => null,
                        'cta_label' => 'About Us',
                        'cta_url' => '/about',
                    ],
                    'business' => [
                        'visible' => true,
                        'heading' => 'Operations, technology, and sustainability',
                        'intro' => 'Three areas that explain how we work.',
                        'items' => [
                            ['title' => 'Operations', 'body' => 'Pond blocks, facilities, a farming-cycle overview, and the sales flow.', 'url' => '/operations'],
                            ['title' => 'Technology & Quality', 'body' => 'Reservoir, water-quality monitoring, feed, biosecurity, and the laboratory.', 'url' => '/technology'],
                            ['title' => 'Sustainability', 'body' => 'Wastewater treatment through the WWTP and operational principles.', 'url' => '/sustainability'],
                        ],
                    ],
                    'sustainability' => [
                        'visible' => true,
                        'heading' => 'Water and environmental management',
                        'body' => 'Seawater is stored and filtered through a central reservoir before flowing into the ponds. Pond wastewater is treated through the wastewater treatment plant (WWTP).',
                        'image_id' => null,
                        'cta_label' => 'Explore Sustainability',
                        'cta_url' => '/sustainability',
                    ],
                    'gallery_teaser' => [
                        'visible' => true,
                        'heading' => 'Gallery',
                        'body' => 'Documentation of ponds, facilities, and harvests at Terraqua.',
                    ],
                    'cta' => [
                        'visible' => true,
                        'heading' => "Let's grow together",
                        'body' => 'Reach us through our official channels.',
                        'button_label' => 'Contact Us',
                        'button_url' => '/partnership',
                    ],
                ],
            ],

            'about' => [
                'title' => 'About Us',
                'slug' => 'about',
                'meta_title' => 'About PT Terraqua Alam Nusantara in Membalong — Terraqua',
                'meta_description' => 'PT Terraqua Alam Nusantara was founded in 2022 and operates 42 hectares of shrimp ponds in Membalong, Belitung Island.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'About Us',
                        'intro' => 'PT Terraqua Alam Nusantara was founded in 2022 and operates shrimp ponds in Membalong, Belitung Island.',
                    ],
                    'story' => [
                        'visible' => true,
                        'heading' => 'It started with a pond in Membalong',
                        'body' => 'Since 2022, Terraqua has managed 42 hectares of ponds in Membalong, Belitung Island. The 2026 company profile records 65 production ponds operating when the profile was compiled, with a target of 100 ponds in 2026.',
                        'image_id' => null,
                    ],
                    'values' => [
                        'visible' => false,
                        'heading' => 'Values we hold',
                        'intro' => null,
                        'items' => [
                            ['title' => 'Integrity', 'body' => 'Operating according to procedures and keeping information clear.'],
                            ['title' => 'Sustainability', 'body' => 'Managing water and the environment as part of daily operations.'],
                            ['title' => 'Quality', 'body' => 'Monitoring water quality and shrimp health throughout the cycle.'],
                        ],
                    ],
                    'expansion' => [
                        'visible' => false,
                        'heading' => 'Expansion plans',
                        'body' => 'The company profile mentions acquisitions, new ponds, a hatchery, and long-term cold storage and processing plans.',
                        'note' => 'Dated plan; status and realisation await management confirmation.',
                    ],
                    'download' => [
                        'visible' => false,
                        'heading' => 'Company profile',
                        'body' => 'A public PDF version is being prepared.',
                        'button_label' => null,
                        'button_url' => null,
                    ],
                ],
            ],

            'operations' => [
                'title' => 'Operations',
                'slug' => 'operations',
                'meta_title' => 'Operations — Terraqua',
                'meta_description' => 'Pond operations in Membalong, Belitung: 65 production ponds, blocks, facilities, farming cycle, and the sales flow through traders.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Pond Operations',
                        'intro' => 'Terraqua ponds are located in Membalong, Belitung Island, across 42 hectares.',
                    ],
                    'overview' => [
                        'visible' => true,
                        'heading' => 'Ponds in Membalong',
                        'body' => 'When the 2026 company profile was compiled, 65 production ponds were operating: block A holds 5 ponds and blocks B to F hold 12 each. The 2026 target is 100 ponds. Supporting facilities include holding ponds, a reservoir, a wastewater treatment plant, a shrimp-health laboratory, and a 60-person staff mess.',
                        'image_id' => null,
                    ],
                    'blocks' => [
                        'visible' => true,
                        'heading' => 'Block layout',
                        'intro' => 'Pond counts according to the 2026 company profile. Figures may change as operations are updated.',
                        'items' => [
                            ['name' => 'Block A', 'ponds' => '5 ponds', 'note' => '2026 profile'],
                            ['name' => 'Block B', 'ponds' => '12 ponds', 'note' => '2026 profile'],
                            ['name' => 'Block C', 'ponds' => '12 ponds', 'note' => '2026 profile'],
                            ['name' => 'Block D', 'ponds' => '12 ponds', 'note' => '2026 profile'],
                            ['name' => 'Block E', 'ponds' => '12 ponds', 'note' => '2026 profile'],
                            ['name' => 'Block F', 'ponds' => '12 ponds', 'note' => '2026 profile'],
                        ],
                    ],
                    'facilities' => [
                        'visible' => true,
                        'heading' => 'Facilities',
                        'intro' => 'Facilities recorded in the 2026 company profile.',
                        'items' => [
                            ['title' => 'Holding ponds', 'body' => 'Store water before it is treated and distributed to the grow-out ponds.', 'image_id' => null],
                            ['title' => 'Central reservoir', 'body' => 'Stores and filters seawater for the farm.', 'image_id' => null],
                            ['title' => 'Wastewater treatment', 'body' => 'Treats pond wastewater before release.', 'image_id' => null],
                            ['title' => 'Shrimp-health laboratory', 'body' => 'Supports shrimp health monitoring during the cycle.', 'image_id' => null],
                            ['title' => 'Staff mess', 'body' => 'Accommodation for up to 60 people.', 'image_id' => null],
                        ],
                    ],
                    'cycle' => [
                        'visible' => true,
                        'heading' => 'Farming cycle overview',
                        'intro' => 'A summary from the company profile. Details for weeks 4–10 and harvest size units await confirmation from the operations team.',
                        'items' => [
                            ['week' => 'Weeks 1–2', 'title' => 'Pond preparation', 'body' => 'Preparing ponds before stocking.'],
                            ['week' => 'Week 3', 'title' => 'Post-larva stocking', 'body' => 'Post-larvae are stocked into the grow-out ponds.'],
                            ['week' => 'Weeks 11–22', 'title' => 'Grow-out', 'body' => 'Rearing shrimp until harvest.'],
                            ['week' => 'Weeks 14, 18, 22', 'title' => 'Harvest', 'body' => 'Partial and main harvests according to the profile schedule.'],
                        ],
                    ],
                    'sales' => [
                        'visible' => true,
                        'heading' => 'Sales flow',
                        'intro' => 'Harvests are channelled through traders. The number of active contracts awaits company confirmation.',
                        'items' => [
                            ['title' => 'Terraqua', 'body' => 'Harvests from the ponds in Membalong.'],
                            ['title' => 'Trader', 'body' => 'Traders distribute the harvest to processors.'],
                            ['title' => 'Cold storage and processing', 'body' => 'Final processing for the export market.'],
                        ],
                    ],
                ],
            ],

            'technology' => [
                'title' => 'Technology & Quality',
                'slug' => 'technology',
                'meta_title' => 'Technology & Quality — Terraqua',
                'meta_description' => 'Water management, central reservoir filtration, biosecurity, and shrimp-health monitoring at the Terraqua farm in Membalong, Belitung.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Technology & Quality',
                        'intro' => 'Water management and quality monitoring throughout the farming cycle.',
                    ],
                    'water' => [
                        'visible' => true,
                        'heading' => 'From sea to pond',
                        'body' => 'A central reservoir stores and filters seawater before it flows into the ponds. This helps keep water conditions stable for farming.',
                        'image_id' => null,
                        'items' => [
                            ['title' => 'Storage', 'body' => 'Seawater is stored in a central reservoir.'],
                            ['title' => 'Filtration', 'body' => 'Water is filtered before entering the ponds.'],
                            ['title' => 'Distribution', 'body' => 'Water flows to the ponds as operations require.'],
                            ['title' => 'Monitoring', 'body' => 'Water quality is monitored throughout the cycle.'],
                        ],
                    ],
                    'quality' => [
                        'visible' => true,
                        'heading' => 'Quality and biosecurity',
                        'intro' => 'Operational practices recorded in the company profile.',
                        'items' => [
                            ['title' => 'Feed', 'body' => 'Feeding follows the needs of the crop.'],
                            ['title' => 'Biosecurity', 'body' => 'Procedures protect shrimp health.'],
                            ['title' => 'Shrimp-health laboratory', 'body' => 'Shrimp health monitoring is supported by the on-site laboratory.'],
                        ],
                    ],
                ],
            ],

            'sustainability' => [
                'title' => 'Sustainability',
                'slug' => 'sustainability',
                'meta_title' => 'Sustainability — Terraqua',
                'meta_description' => 'Water and environmental management at Terraqua, including wastewater treatment through the WWTP and responsible pond operations in Belitung.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Sustainability',
                        'intro' => 'Water and environmental management as part of pond operations.',
                    ],
                    'ipal' => [
                        'visible' => true,
                        'heading' => 'Wastewater management',
                        'body' => 'A wastewater treatment plant (WWTP) treats pond wastewater. The 2026 company profile records this as part of environmental management.',
                        'image_id' => null,
                    ],
                    'principles' => [
                        'visible' => true,
                        'heading' => 'Operating principles',
                        'intro' => 'Principles we can explain without certification claims.',
                        'items' => [
                            ['title' => 'Water management', 'body' => 'Water is stored, filtered, and treated before release.'],
                            ['title' => 'Operational compliance', 'body' => 'Operations follow the applicable internal procedures.'],
                            ['title' => 'Transparency', 'body' => 'Documents and monitoring evidence will be added once approved.'],
                        ],
                    ],
                ],
            ],

            'gallery' => [
                'title' => 'Gallery',
                'slug' => 'gallery',
                'meta_title' => 'Gallery — Terraqua',
                'meta_description' => 'Photos of Terraqua ponds, facilities, and harvests at the shrimp farm in Membalong, Belitung Island.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Gallery',
                        'intro' => 'Documentation of ponds, facilities, and harvest activities.',
                    ],
                    'note' => [
                        'visible' => true,
                        'body' => 'Photos of ponds and harvests from the 2026 Terraqua company profile.',
                    ],
                ],
            ],

            'contact' => [
                'title' => 'Contact',
                'slug' => 'contact',
                'meta_title' => 'Contact — Terraqua',
                'meta_description' => 'Contact PT Terraqua Alam Nusantara in Membalong, Belitung for inquiries, partnerships, or complaints through the official channels.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Contact',
                        'intro' => 'Reach PT Terraqua Alam Nusantara through our official channels.',
                    ],
                    'location' => [
                        'visible' => true,
                        'heading' => 'Pond location',
                        'body' => 'Terraqua ponds are located in Membalong, Belitung Island. The office address and map coordinates await company confirmation.',
                        'map_note' => 'Map coordinates and links have not been approved yet.',
                    ],
                    'channels_note' => [
                        'visible' => true,
                        'heading' => 'Official channels',
                        'body' => 'Phone, WhatsApp, and office address are being confirmed. The official email is available on this page.',
                    ],
                ],
            ],
        ];
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    private function photos(): array
    {
        return [
            'hero-tambak.jpg' => ['Tambak Terraqua dari udara', 'Tambak Terraqua dari udara'],
            'denah-tambak.jpg' => ['Denah blok tambak A–F di Membalong', 'Denah blok tambak A–F di Membalong'],
            'kolam-aerator.jpg' => ['Kolam budidaya dengan aerator', 'Kolam budidaya dengan aerator'],
            'kolam-reservoir.jpg' => ['Reservoir dan aerator tambak', 'Reservoir penyaringan air laut'],
            'kolam-tandon.jpg' => ['Kolam tandon dengan latar laut', 'Kolam tandon dengan latar laut'],
            'udang-closeup.jpg' => ['Udang di dalam air', 'Udang hasil budidaya Terraqua'],
            'kolam-hijau.jpg' => ['Kolam budidaya dari udara', 'Kolam budidaya dari udara'],
        ];
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function pages(): array
    {
        return [
            'home' => [
                'title' => 'Beranda',
                'slug' => 'beranda',
                'meta_title' => 'Terraqua — Budidaya Udang di Membalong, Belitung',
                'meta_description' => 'PT Terraqua Alam Nusantara mengelola tambak udang di Membalong, Pulau Belitung sejak 2022, dengan 42 hektare lahan dan 65 kolam produksi.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Budidaya udang di Membalong, Belitung',
                        'summary' => 'PT Terraqua Alam Nusantara mengelola tambak udang di Pulau Belitung sejak 2022, dengan pengelolaan air dan fasilitas pendukung di kawasan tambak.',
                        'image_id' => null,
                        'primary_cta_label' => 'Jelajahi Operasional',
                        'primary_cta_url' => '/operations',
                        'secondary_cta_label' => 'Hubungi Kami',
                        'secondary_cta_url' => '/contact',
                    ],
                    'facts' => [
                        'visible' => true,
                        'heading' => 'Sekilas Terraqua',
                        'note' => 'Menurut company profile 2026.',
                        'items' => [
                            ['value' => '2022', 'label' => 'Tahun berdiri'],
                            ['value' => 'Membalong', 'label' => 'Lokasi tambak, Pulau Belitung'],
                            ['value' => '42 ha', 'label' => 'Luas lahan'],
                            ['value' => '65', 'label' => 'Kolam operasi saat profil disusun'],
                        ],
                    ],
                    'who_we_are' => [
                        'visible' => true,
                        'heading' => 'Budidaya udang dengan pengelolaan yang terukur',
                        'body' => 'PT Terraqua Alam Nusantara mengelola tambak udang di Pulau Belitung sejak 2022, dengan pengelolaan air dan fasilitas pendukung di kawasan tambak.',
                        'image_id' => null,
                        'cta_label' => 'Tentang Kami',
                        'cta_url' => '/about',
                    ],
                    'business' => [
                        'visible' => true,
                        'heading' => 'Operasional, teknologi, dan keberlanjutan',
                        'intro' => 'Tiga bagian utama yang menjelaskan cara kami bekerja.',
                        'items' => [
                            ['title' => 'Operasional', 'body' => 'Blok tambak, fasilitas, ringkasan siklus budidaya, dan jalur penjualan.', 'url' => '/operations'],
                            ['title' => 'Teknologi & Kualitas', 'body' => 'Reservoir, pemantauan kualitas air, pakan, biosekuriti, dan laboratorium.', 'url' => '/technology'],
                            ['title' => 'Keberlanjutan', 'body' => 'Pengelolaan air limbah melalui IPAL dan prinsip operasional.', 'url' => '/sustainability'],
                        ],
                    ],
                    'sustainability' => [
                        'visible' => true,
                        'heading' => 'Pengelolaan air dan lingkungan',
                        'body' => 'Air laut ditampung dan disaring melalui reservoir sebelum dialirkan ke kolam. Air limbah tambak diolah melalui instalasi pengolahan air limbah (IPAL).',
                        'image_id' => null,
                        'cta_label' => 'Pelajari Keberlanjutan',
                        'cta_url' => '/sustainability',
                    ],
                    'gallery_teaser' => [
                        'visible' => true,
                        'heading' => 'Galeri',
                        'body' => 'Dokumentasi tambak, fasilitas, dan hasil panen Terraqua.',
                    ],
                    'cta' => [
                        'visible' => true,
                        'heading' => 'Mari tumbuh bersama',
                        'body' => 'Sampaikan kebutuhan Anda melalui kanal resmi yang tersedia.',
                        'button_label' => 'Hubungi Kami',
                        'button_url' => '/partnership',
                    ],
                ],
            ],

            'about' => [
                'title' => 'Tentang Kami',
                'slug' => 'about',
                'meta_title' => 'Tentang PT Terraqua Alam Nusantara di Membalong — Terraqua',
                'meta_description' => 'PT Terraqua Alam Nusantara berdiri pada 2022 dan mengelola tambak udang seluas 42 hektare di Membalong, Pulau Belitung.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Tentang Kami',
                        'intro' => 'PT Terraqua Alam Nusantara berdiri pada 2022 dan menjalankan budidaya udang di Membalong, Pulau Belitung.',
                    ],
                    'story' => [
                        'visible' => true,
                        'heading' => 'Berawal dari tambak di Membalong',
                        'body' => 'Sejak 2022, Terraqua mengelola lahan tambak seluas 42 hektare di Membalong, Pulau Belitung. Profil perusahaan 2026 mencatat 65 kolam produksi yang beroperasi saat profil disusun, dengan target 100 kolam pada 2026.',
                        'image_id' => null,
                    ],
                    'values' => [
                        'visible' => false,
                        'heading' => 'Nilai yang kami pegang',
                        'intro' => null,
                        'items' => [
                            ['title' => 'Integritas', 'body' => 'Menjalankan operasional sesuai prosedur dan menjaga kejelasan informasi.'],
                            ['title' => 'Keberlanjutan', 'body' => 'Mengelola air dan lingkungan sebagai bagian dari operasi sehari-hari.'],
                            ['title' => 'Mutu', 'body' => 'Memantau kualitas air dan kesehatan udang selama siklus budidaya.'],
                        ],
                    ],
                    'expansion' => [
                        'visible' => false,
                        'heading' => 'Rencana pengembangan',
                        'body' => 'Profil perusahaan menyebut rencana akuisisi, pembukaan tambak, pembangunan hatchery, serta cold storage dan pengolahan dalam jangka panjang.',
                        'note' => 'Rencana bertanggal; status dan realisasi menunggu konfirmasi manajemen.',
                    ],
                    'download' => [
                        'visible' => false,
                        'heading' => 'Profil perusahaan',
                        'body' => 'Versi PDF untuk publik sedang disiapkan dan belum tersedia.',
                        'button_label' => null,
                        'button_url' => null,
                    ],
                ],
            ],

            'operations' => [
                'title' => 'Operasional',
                'slug' => 'operations',
                'meta_title' => 'Operasional Tambak Udang — Terraqua',
                'meta_description' => 'Tambak udang Terraqua di Membalong, Belitung: 65 kolam operasi, fasilitas tandon, reservoir, IPAL, laboratorium, dan siklus budidaya.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Operasional Tambak',
                        'intro' => 'Tambak Terraqua berada di Membalong, Pulau Belitung, dengan lahan seluas 42 hektare.',
                    ],
                    'overview' => [
                        'visible' => true,
                        'heading' => 'Tambak di Membalong',
                        'body' => 'Saat company profile 2026 disusun, tercatat 65 kolam produksi yang beroperasi: blok A berisi 5 kolam dan blok B hingga F masing-masing 12 kolam. Target 2026 adalah 100 kolam. Fasilitas pendukung mencakup kolam tandon, reservoir, IPAL, laboratorium kesehatan udang, dan mes berkapasitas 60 orang.',
                        'image_id' => null,
                    ],
                    'blocks' => [
                        'visible' => true,
                        'heading' => 'Susunan blok',
                        'intro' => 'Jumlah kolam menurut company profile 2026. Angka ini dapat berubah setelah pembaruan operasional.',
                        'items' => [
                            ['name' => 'Blok A', 'ponds' => '5 kolam', 'note' => 'Profil 2026'],
                            ['name' => 'Blok B', 'ponds' => '12 kolam', 'note' => 'Profil 2026'],
                            ['name' => 'Blok C', 'ponds' => '12 kolam', 'note' => 'Profil 2026'],
                            ['name' => 'Blok D', 'ponds' => '12 kolam', 'note' => 'Profil 2026'],
                            ['name' => 'Blok E', 'ponds' => '12 kolam', 'note' => 'Profil 2026'],
                            ['name' => 'Blok F', 'ponds' => '12 kolam', 'note' => 'Profil 2026'],
                        ],
                    ],
                    'facilities' => [
                        'visible' => true,
                        'heading' => 'Fasilitas',
                        'intro' => 'Fasilitas yang tercatat dalam company profile 2026.',
                        'items' => [
                            ['title' => 'Kolam tandon', 'body' => 'Menampung air sebelum diolah dan dialirkan ke kolam budidaya.', 'image_id' => null],
                            ['title' => 'Reservoir terpusat', 'body' => 'Menampung dan menyaring air laut untuk kebutuhan tambak.', 'image_id' => null],
                            ['title' => 'IPAL', 'body' => 'Instalasi pengolahan air limbah tambak.', 'image_id' => null],
                            ['title' => 'Laboratorium kesehatan udang', 'body' => 'Mendukung pemantauan kesehatan udang selama siklus budidaya.', 'image_id' => null],
                            ['title' => 'Mes', 'body' => 'Fasilitas mess berkapasitas 60 orang.', 'image_id' => null],
                        ],
                    ],
                    'cycle' => [
                        'visible' => true,
                        'heading' => 'Ringkasan siklus budidaya',
                        'intro' => 'Ringkasan dari company profile. Rincian minggu 4–10 dan satuan ukuran panen menunggu konfirmasi tim operasional.',
                        'items' => [
                            ['week' => 'Minggu 1–2', 'title' => 'Persiapan kolam', 'body' => 'Persiapan kolam sebelum penebaran.'],
                            ['week' => 'Minggu 3', 'title' => 'Penebaran benur', 'body' => 'Benur ditebar ke kolam budidaya.'],
                            ['week' => 'Minggu 11–22', 'title' => 'Pemeliharaan', 'body' => 'Pemeliharaan udang hingga panen.'],
                            ['week' => 'Minggu 14, 18, 22', 'title' => 'Panen', 'body' => 'Panen parsial dan panen raya sesuai jadwal profil.'],
                        ],
                    ],
                    'sales' => [
                        'visible' => true,
                        'heading' => 'Jalur penjualan',
                        'intro' => 'Hasil budidaya disalurkan melalui trader. Jumlah kontrak aktif menunggu konfirmasi perusahaan.',
                        'items' => [
                            ['title' => 'Terraqua', 'body' => 'Hasil panen dari tambak di Membalong.'],
                            ['title' => 'Trader', 'body' => 'Trader menyalurkan hasil ke pengolah.'],
                            ['title' => 'Cold storage dan pengolahan', 'body' => 'Pengolahan hasil akhir untuk pasar ekspor.'],
                        ],
                    ],
                ],
            ],

            'technology' => [
                'title' => 'Teknologi & Kualitas',
                'slug' => 'technology',
                'meta_title' => 'Teknologi & Kualitas Budidaya Udang — Terraqua',
                'meta_description' => 'Reservoir terpusat, pemantauan kualitas air, biosekuriti, dan laboratorium kesehatan udang di tambak Terraqua, Membalong.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Teknologi & Kualitas',
                        'intro' => 'Pengelolaan air dan pemantauan mutu selama siklus budidaya.',
                    ],
                    'water' => [
                        'visible' => true,
                        'heading' => 'Dari laut ke kolam',
                        'body' => 'Reservoir terpusat menampung dan menyaring air laut sebelum air dialirkan ke kolam. Alur ini membantu menjaga kondisi air yang stabil untuk budidaya.',
                        'image_id' => null,
                        'items' => [
                            ['title' => 'Penampungan', 'body' => 'Air laut ditampung di reservoir terpusat.'],
                            ['title' => 'Penyaringan', 'body' => 'Air disaring sebelum dialirkan ke kolam.'],
                            ['title' => 'Distribusi', 'body' => 'Air dialirkan ke kolam sesuai kebutuhan operasional.'],
                            ['title' => 'Pemantauan', 'body' => 'Kualitas air dipantau selama siklus budidaya.'],
                        ],
                    ],
                    'quality' => [
                        'visible' => true,
                        'heading' => 'Mutu dan biosekuriti',
                        'intro' => 'Praktik operasional yang tercatat dalam profil perusahaan.',
                        'items' => [
                            ['title' => 'Pakan', 'body' => 'Pemberian pakan mengikuti kebutuhan budidaya.'],
                            ['title' => 'Biosekuriti', 'body' => 'Penerapan prosedur untuk menjaga kesehatan udang.'],
                            ['title' => 'Laboratorium kesehatan udang', 'body' => 'Pemantauan kesehatan udang didukung laboratorium tambak.'],
                        ],
                    ],
                ],
            ],

            'sustainability' => [
                'title' => 'Keberlanjutan',
                'slug' => 'sustainability',
                'meta_title' => 'Keberlanjutan & Pengelolaan Air Tambak — Terraqua',
                'meta_description' => 'Pengelolaan air dan limbah tambak melalui reservoir dan IPAL, serta prinsip operasional berkelanjutan Terraqua di Belitung.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Keberlanjutan',
                        'intro' => 'Pengelolaan air dan lingkungan sebagai bagian dari operasional tambak.',
                    ],
                    'ipal' => [
                        'visible' => true,
                        'heading' => 'Pengelolaan air limbah',
                        'body' => 'Instalasi pengolahan air limbah (IPAL) digunakan untuk mengolah air limbah tambak. Fungsi ini tercatat dalam company profile 2026 sebagai bagian dari pengelolaan lingkungan.',
                        'image_id' => null,
                    ],
                    'principles' => [
                        'visible' => true,
                        'heading' => 'Prinsip operasional',
                        'intro' => 'Ringkasan prinsip yang dapat dijelaskan tanpa klaim sertifikasi.',
                        'items' => [
                            ['title' => 'Pengelolaan air', 'body' => 'Air ditampung, disaring, dan diolah sebelum dilepas kembali.'],
                            ['title' => 'Kepatuhan operasional', 'body' => 'Operasional mengikuti prosedur internal yang berlaku.'],
                            ['title' => 'Transparansi', 'body' => 'Dokumen dan bukti pemantauan akan ditambahkan setelah disetujui.'],
                        ],
                    ],
                ],
            ],

            'gallery' => [
                'title' => 'Galeri',
                'slug' => 'gallery',
                'meta_title' => 'Galeri Tambak Udang Membalong — Terraqua',
                'meta_description' => 'Dokumentasi tambak udang, fasilitas, dan hasil panen PT Terraqua Alam Nusantara di Membalong, Pulau Belitung.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Galeri',
                        'intro' => 'Dokumentasi tambak, fasilitas, dan kegiatan panen.',
                    ],
                    'note' => [
                        'visible' => true,
                        'body' => 'Foto tambak dan hasil panen dari company profile Terraqua 2026.',
                    ],
                ],
            ],

            'contact' => [
                'title' => 'Kontak',
                'slug' => 'contact',
                'meta_title' => 'Hubungi PT Terraqua Alam Nusantara — Terraqua',
                'meta_description' => 'Hubungi PT Terraqua Alam Nusantara di Membalong, Belitung. Kirim pertanyaan, kemitraan, atau pengaduan melalui kanal resmi.',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Kontak',
                        'intro' => 'Hubungi PT Terraqua Alam Nusantara melalui kanal resmi yang tersedia.',
                    ],
                    'location' => [
                        'visible' => true,
                        'heading' => 'Lokasi tambak',
                        'body' => 'Tambak Terraqua berada di Membalong, Pulau Belitung. Alamat kantor dan koordinat peta menunggu konfirmasi perusahaan.',
                        'map_note' => 'Koordinat dan tautan peta belum disahkan.',
                    ],
                    'channels_note' => [
                        'visible' => true,
                        'heading' => 'Kanal resmi',
                        'body' => 'Telepon, WhatsApp, dan alamat kantor sedang dikonfirmasi. Email resmi tersedia di halaman ini.',
                    ],
                ],
            ],
        ];
    }
}
