<?php

namespace Database\Seeders;

use App\ContentStatus;
use App\Models\GalleryItem;
use App\Models\MediaAsset;
use App\Models\Page;
use App\Models\PageTranslation;
use App\Models\SiteSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContentSeeder extends Seeder
{
    /**
     * Seed the seven pages with content that is safe to show in local/staging.
     *
     * Every editorial sentence that is not yet approved by the company is
     * marked "[Contoh — menunggu persetujuan]" so it cannot silently reach
     * production. Figures that PRD §1.3 asks to withhold are not seeded.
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
                'email' => null,
                'phone' => null,
                'whatsapp' => null,
                'map_url' => null,
                'map_embed_url' => null,
            ],
            'social_links' => [],
            'footer' => [
                'copyright' => null,
                'note' => 'PT Terraqua Alam Nusantara — Membalong, Pulau Belitung.',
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

        $media = $this->seedMedia();
        $this->assignImages($media);
        $this->seedGallery($media);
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
            $translation = PageTranslation::query()
                ->whereHas('page', fn ($query) => $query->where('page_key', $key))
                ->first();

            if (! $translation) {
                continue;
            }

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
                    'sort_order' => ++$sort,
                    'status' => ContentStatus::Published,
                ],
            );
        }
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
            'udang-panen.jpg' => ['Udang hasil panen di tangan', 'Hasil panen udang'],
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
                'meta_description' => 'PT Terraqua Alam Nusantara: tambak udang di Membalong, Pulau Belitung, berdiri 2022.',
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
                        'body' => 'Kami menjalankan budidaya udang di Membalong dengan perhatian pada kualitas air, kesehatan udang, dan keberlanjutan lingkungan. [Contoh — menunggu persetujuan]',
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
                        'button_url' => '/contact',
                    ],
                ],
            ],

            'about' => [
                'title' => 'Tentang Kami',
                'slug' => 'about',
                'blocks' => [
                    'hero' => [
                        'visible' => true,
                        'title' => 'Tentang Kami',
                        'intro' => 'PT Terraqua Alam Nusantara berdiri pada 2022 dan menjalankan budidaya udang di Membalong, Pulau Belitung.',
                    ],
                    'story' => [
                        'visible' => true,
                        'heading' => 'Berawal dari tambak di Membalong',
                        'body' => 'Sejak 2022, Terraqua mengelola lahan tambak seluas 42 hektare di Membalong, Pulau Belitung. Profil perusahaan 2026 mencatat 65 kolam produksi yang beroperasi saat profil disusun, dengan target 100 kolam pada 2026. [Contoh — menunggu persetujuan]',
                        'image_id' => null,
                    ],
                    'values' => [
                        'visible' => true,
                        'heading' => 'Nilai yang kami pegang',
                        'intro' => '[Contoh — menunggu persetujuan]',
                        'items' => [
                            ['title' => 'Integritas', 'body' => 'Menjalankan operasional sesuai prosedur dan menjaga kejelasan informasi.'],
                            ['title' => 'Keberlanjutan', 'body' => 'Mengelola air dan lingkungan sebagai bagian dari operasi sehari-hari.'],
                            ['title' => 'Mutu', 'body' => 'Memantau kualitas air dan kesehatan udang selama siklus budidaya.'],
                        ],
                    ],
                    'expansion' => [
                        'visible' => false,
                        'heading' => 'Rencana pengembangan',
                        'body' => 'Profil perusahaan menyebut rencana akuisisi, pembukaan tambak, pembangunan hatchery, serta cold storage dan pengolahan dalam jangka panjang. [Contoh — menunggu persetujuan]',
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
                        'body' => 'Email, telepon, dan WhatsApp resmi sedang dikonfirmasi. Kanal yang belum disahkan tidak ditampilkan di situs.',
                    ],
                ],
            ],
        ];
    }
}
