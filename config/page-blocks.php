<?php

/**
 * Fixed content blocks for each page template in the L package.
 *
 * The Filament page resource builds its form from this schema, and the public
 * Blade views read the same keys. Add a section here and render it in the
 * matching view under resources/views/pages.
 */
return [
    'home' => [
        'label' => 'Beranda',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'summary', 'label' => 'Ringkasan', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto hero', 'type' => 'media'],
                    ['key' => 'primary_cta_label', 'label' => 'Label tombol utama', 'type' => 'text'],
                    ['key' => 'primary_cta_url', 'label' => 'Tautan tombol utama', 'type' => 'text', 'help' => 'Gunakan path internal, mis. /operations'],
                    ['key' => 'secondary_cta_label', 'label' => 'Label tombol kedua', 'type' => 'text'],
                    ['key' => 'secondary_cta_url', 'label' => 'Tautan tombol kedua', 'type' => 'text'],
                ],
            ],
            'facts' => [
                'label' => 'Sekilas Terraqua',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul bagian', 'type' => 'text'],
                    ['key' => 'note', 'label' => 'Keterangan sumber', 'type' => 'text'],
                    [
                        'key' => 'items',
                        'label' => 'Butir ringkasan',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'value', 'label' => 'Nilai', 'type' => 'text'],
                            ['key' => 'label', 'label' => 'Label', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'who_we_are' => [
                'label' => 'Tentang singkat',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                    ['key' => 'cta_label', 'label' => 'Label tautan', 'type' => 'text'],
                    ['key' => 'cta_url', 'label' => 'Tautan', 'type' => 'text'],
                ],
            ],
            'business' => [
                'label' => 'Our Business',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Kartu',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                            ['key' => 'url', 'label' => 'Tautan', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'sustainability' => [
                'label' => 'Keberlanjutan',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                    ['key' => 'cta_label', 'label' => 'Label tautan', 'type' => 'text'],
                    ['key' => 'cta_url', 'label' => 'Tautan', 'type' => 'text'],
                ],
            ],
            'gallery_teaser' => [
                'label' => 'Galeri (cuplikan)',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'cta' => [
                'label' => 'Ajakan kontak',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'button_label', 'label' => 'Label tombol', 'type' => 'text'],
                    ['key' => 'button_url', 'label' => 'Tautan tombol', 'type' => 'text'],
                ],
            ],
        ],
    ],

    'about' => [
        'label' => 'Tentang Kami',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'story' => [
                'label' => 'Sejarah',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                ],
            ],
            'values' => [
                'label' => 'Nilai',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Butir nilai',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
            'expansion' => [
                'label' => 'Rencana pengembangan',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'note', 'label' => 'Catatan status', 'type' => 'text'],
                ],
            ],
            'download' => [
                'label' => 'Unduh profil',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'button_label', 'label' => 'Label tombol', 'type' => 'text'],
                    ['key' => 'button_url', 'label' => 'Tautan dokumen', 'type' => 'text'],
                ],
            ],
        ],
    ],

    'operations' => [
        'label' => 'Operasional',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'overview' => [
                'label' => 'Ringkasan',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                ],
            ],
            'blocks' => [
                'label' => 'Blok tambak',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Blok',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'name', 'label' => 'Nama blok', 'type' => 'text'],
                            ['key' => 'ponds', 'label' => 'Jumlah kolam', 'type' => 'text'],
                            ['key' => 'note', 'label' => 'Keterangan', 'type' => 'text'],
                        ],
                    ],
                ],
            ],
            'facilities' => [
                'label' => 'Fasilitas',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Fasilitas',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Nama', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Deskripsi', 'type' => 'textarea'],
                            ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                        ],
                    ],
                ],
            ],
            'cycle' => [
                'label' => 'Siklus budidaya',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Tahapan',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'week', 'label' => 'Minggu', 'type' => 'text'],
                            ['key' => 'title', 'label' => 'Tahap', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Keterangan', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
            'sales' => [
                'label' => 'Jalur penjualan',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Tahap alur',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Tahap', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Keterangan', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
        ],
    ],

    'technology' => [
        'label' => 'Teknologi & Kualitas',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'water' => [
                'label' => 'Pengelolaan air',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                    [
                        'key' => 'items',
                        'label' => 'Alur air',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Tahap', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Keterangan', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
            'quality' => [
                'label' => 'Mutu dan biosekuriti',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Aspek mutu',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Aspek', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Keterangan', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
        ],
    ],

    'sustainability' => [
        'label' => 'Keberlanjutan',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'ipal' => [
                'label' => 'Pengelolaan air limbah',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'image_id', 'label' => 'Foto', 'type' => 'media'],
                ],
            ],
            'principles' => [
                'label' => 'Prinsip',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                    [
                        'key' => 'items',
                        'label' => 'Butir',
                        'type' => 'items',
                        'items' => [
                            ['key' => 'title', 'label' => 'Judul', 'type' => 'text'],
                            ['key' => 'body', 'label' => 'Keterangan', 'type' => 'textarea'],
                        ],
                    ],
                ],
            ],
        ],
    ],

    'gallery' => [
        'label' => 'Galeri',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'note' => [
                'label' => 'Catatan',
                'fields' => [
                    ['key' => 'body', 'label' => 'Isi catatan', 'type' => 'textarea'],
                ],
            ],
        ],
    ],

    'contact' => [
        'label' => 'Kontak',
        'sections' => [
            'hero' => [
                'label' => 'Hero',
                'fields' => [
                    ['key' => 'title', 'label' => 'Judul', 'type' => 'text', 'required' => true],
                    ['key' => 'intro', 'label' => 'Pengantar', 'type' => 'textarea'],
                ],
            ],
            'location' => [
                'label' => 'Lokasi',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                    ['key' => 'map_note', 'label' => 'Catatan peta', 'type' => 'text'],
                ],
            ],
            'channels_note' => [
                'label' => 'Kanal kontak',
                'fields' => [
                    ['key' => 'heading', 'label' => 'Judul', 'type' => 'text'],
                    ['key' => 'body', 'label' => 'Isi', 'type' => 'textarea'],
                ],
            ],
        ],
    ],
];
