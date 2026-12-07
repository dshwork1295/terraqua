<x-layouts.app :settings="$settings" title="Kebijakan Privasi — {{ $settings->site_name }}">
    <x-page-hero
        title="Kebijakan Privasi"
        intro="Bagaimana PT Terraqua Alam Nusantara menangani informasi yang Anda berikan melalui situs ini."
        current="Kebijakan Privasi"
    />

    <section class="bg-surface-white">
        <div class="mx-auto max-w-3xl px-5 py-16 sm:px-8 lg:px-12">
            <p class="rounded-md border border-focus/40 bg-focus/10 p-4 text-sm text-ink">
                Draf — menunggu peninjauan hukum dan penetapan kebijakan retensi oleh perusahaan.
            </p>

            <div class="mt-8 space-y-8 text-sm leading-relaxed text-ink-muted">
                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">1. Ruang lingkup</h2>
                    <p class="mt-2">
                        Kebijakan ini berlaku untuk situs company profile Terraqua. Pada paket dasar, situs belum
                        menyediakan formulir bisnis, pengaduan, atau lamaran; kanal yang tersedia hanya kontak resmi
                        yang ditampilkan.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">2. Data yang diproses</h2>
                    <ul class="mt-2 list-disc space-y-1 pl-5">
                        <li>Data teknis dari server, seperti alamat IP dan waktu akses, untuk keamanan dan pemeliharaan.</li>
                        <li>Data yang Anda kirim secara sukarela melalui email atau WhatsApp resmi.</li>
                        <li>Preferensi teknis yang diperlukan agar situs berfungsi dengan baik.</li>
                    </ul>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">3. Penggunaan data</h2>
                    <p class="mt-2">
                        Data digunakan untuk menjawab pertanyaan, menjaga keamanan situs, dan memenuhi kewajiban
                        operasional. Data tidak dijual atau digunakan untuk pemasaran tanpa persetujuan.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">4. Berbagi data</h2>
                    <p class="mt-2">
                        Data hanya dibagikan kepada pihak yang membantu operasional situs atau jika diwajibkan hukum,
                        dengan pembatasan sesuai kebutuhan.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">5. Retensi</h2>
                    <p class="mt-2">
                        Durasi penyimpanan mengikuti kebijakan yang ditetapkan perusahaan. Data yang tidak lagi
                        diperlukan akan dihapus atau dianonimkan sesuai prosedur yang berlaku.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">6. Hak Anda</h2>
                    <p class="mt-2">
                        Anda dapat meminta informasi, koreksi, atau penghapusan data melalui kanal resmi yang
                        tercantum di halaman Kontak. Permintaan akan diverifikasi sebelum diproses.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">7. Cookie dan analytics</h2>
                    <p class="mt-2">
                        Analytics tidak diaktifkan pada rilis ini. Jika diaktifkan kemudian, pemberitahuan dan
                        pilihan yang sesuai akan ditambahkan sebelum pengukuran berjalan.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">8. Perubahan kebijakan</h2>
                    <p class="mt-2">
                        Perubahan material akan ditampilkan di halaman ini beserta tanggal pembaruannya.
                    </p>
                </section>

                <section>
                    <h2 class="font-display text-xl font-semibold text-brand-navy">9. Kontak</h2>
                    <p class="mt-2">
                        Pertanyaan tentang privasi dapat disampaikan melalui kanal resmi pada halaman
                        <a href="{{ route('contact') }}" class="font-medium text-brand-primary underline-offset-4 hover:underline">Kontak</a>.
                    </p>
                </section>
            </div>
        </div>
    </section>
</x-layouts.app>
