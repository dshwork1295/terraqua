<x-layouts.app :settings="$settings" title="Kebijakan Privasi — {{ $settings->site_name }}">
    <x-page-hero
        title="Kebijakan Privasi"
        intro="Bagaimana PT Terraqua Alam Nusantara menangani informasi yang Anda berikan melalui situs ini."
        eyebrow="Legal"
        current="Kebijakan Privasi"
    />

    <section class="section">
        <div class="container-page grid gap-10 lg:grid-cols-[16rem_1fr] lg:gap-16">
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Daftar isi</p>
                <ol class="mt-4 space-y-2 text-sm">
                    @foreach ([
                        'ruang-lingkup' => 'Ruang lingkup',
                        'data' => 'Data yang diproses',
                        'penggunaan' => 'Penggunaan data',
                        'berbagi' => 'Berbagi data',
                        'retensi' => 'Retensi',
                        'hak' => 'Hak Anda',
                        'cookie' => 'Cookie & analytics',
                        'perubahan' => 'Perubahan kebijakan',
                        'kontak-privasi' => 'Kontak',
                    ] as $id => $label)
                        <li>
                            <a href="#{{ $id }}" class="inline-flex text-ink-muted transition-colors hover:text-brand-primary">{{ $label }}</a>
                        </li>
                    @endforeach
                </ol>
            </aside>

            <article class="rounded-2xl border border-line bg-white p-6 shadow-card sm:p-10">
                <p class="rounded-xl border border-focus/30 bg-focus/10 p-4 text-sm text-ink">
                    Draf — menunggu peninjauan hukum dan penetapan kebijakan retensi oleh perusahaan.
                </p>

                <div class="prose-id mt-8">
                    <section id="ruang-lingkup">
                        <h2>1. Ruang lingkup</h2>
                        <p class="mt-2">
                            Kebijakan ini berlaku untuk situs company profile Terraqua. Pada paket dasar, situs belum
                            menyediakan formulir bisnis, pengaduan, atau lamaran; kanal yang tersedia hanya kontak resmi
                            yang ditampilkan.
                        </p>
                    </section>

                    <section id="data">
                        <h2>2. Data yang diproses</h2>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li>Data teknis dari server, seperti alamat IP dan waktu akses, untuk keamanan dan pemeliharaan.</li>
                            <li>Data yang Anda kirim secara sukarela melalui email atau WhatsApp resmi.</li>
                            <li>Preferensi teknis yang diperlukan agar situs berfungsi dengan baik.</li>
                        </ul>
                    </section>

                    <section id="penggunaan">
                        <h2>3. Penggunaan data</h2>
                        <p class="mt-2">
                            Data digunakan untuk menjawab pertanyaan, menjaga keamanan situs, dan memenuhi kewajiban
                            operasional. Data tidak dijual atau digunakan untuk pemasaran tanpa persetujuan.
                        </p>
                    </section>

                    <section id="berbagi">
                        <h2>4. Berbagi data</h2>
                        <p class="mt-2">
                            Data hanya dibagikan kepada pihak yang membantu operasional situs atau jika diwajibkan hukum,
                            dengan pembatasan sesuai kebutuhan.
                        </p>
                    </section>

                    <section id="retensi">
                        <h2>5. Retensi</h2>
                        <p class="mt-2">
                            Durasi penyimpanan mengikuti kebijakan yang ditetapkan perusahaan. Data yang tidak lagi
                            diperlukan akan dihapus atau dianonimkan sesuai prosedur yang berlaku.
                        </p>
                    </section>

                    <section id="hak">
                        <h2>6. Hak Anda</h2>
                        <p class="mt-2">
                            Anda dapat meminta informasi, koreksi, atau penghapusan data melalui kanal resmi yang
                            tercantum di halaman Kontak. Permintaan akan diverifikasi sebelum diproses.
                        </p>
                    </section>

                    <section id="cookie">
                        <h2>7. Cookie dan analytics</h2>
                        <p class="mt-2">
                            Analytics tidak diaktifkan pada rilis ini. Jika diaktifkan kemudian, pemberitahuan dan
                            pilihan yang sesuai akan ditambahkan sebelum pengukuran berjalan.
                        </p>
                    </section>

                    <section id="perubahan">
                        <h2>8. Perubahan kebijakan</h2>
                        <p class="mt-2">
                            Perubahan material akan ditampilkan di halaman ini beserta tanggal pembaruannya.
                        </p>
                    </section>

                    <section id="kontak-privasi">
                        <h2>9. Kontak</h2>
                        <p class="mt-2">
                            Pertanyaan tentang privasi dapat disampaikan melalui kanal resmi pada halaman
                            <a href="{{ route('contact') }}">Kontak</a>.
                        </p>
                    </section>
                </div>
            </article>
        </div>
    </section>
</x-layouts.app>
