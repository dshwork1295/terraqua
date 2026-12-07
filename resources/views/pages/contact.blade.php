<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false">
    @php
        $hero = $blocks['hero'] ?? [];
        $location = $blocks['location'] ?? [];
        $channelsNote = $blocks['channels_note'] ?? [];

        $email = $settings->contact('email');
        $phone = $settings->contact('phone');
        $whatsapp = $settings->contact('whatsapp');
        $address = $settings->contact('address');
        $officeHours = $settings->contact('office_hours');
        $mapUrl = \App\Support\Link::url($settings->contact('map_url'));
        $mapEmbedUrl = \App\Support\Link::url($settings->contact('map_embed_url'));
    @endphp

    <x-page-hero
        :title="$hero['title'] ?? 'Kontak'"
        :intro="$hero['intro'] ?? null"
        current="Kontak"
    />

    <section class="bg-surface-white">
        <div class="mx-auto grid max-w-[80rem] gap-12 px-5 py-16 sm:px-8 lg:grid-cols-2 lg:px-12 lg:py-20">
            <div>
                <h2 class="font-display text-3xl font-bold text-brand-navy">{{ $location['heading'] ?? 'Lokasi tambak' }}</h2>
                @if (filled($location['body'] ?? null))
                    <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $location['body'] }}</p>
                @endif

                @if ($address)
                    <div class="mt-6 rounded-lg border border-line bg-surface-mist p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">Alamat</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink">{{ $address }}</p>
                    </div>
                @endif

                @if ($officeHours)
                    <p class="mt-4 text-sm text-ink-muted">Jam layanan: {{ $officeHours }}</p>
                @endif

                @if ($mapEmbedUrl)
                    <div class="mt-6 overflow-hidden rounded-lg border border-line">
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            title="Peta lokasi Terraqua"
                            class="aspect-[4/3] w-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                @elseif ($mapUrl)
                    <a href="{{ $mapUrl }}" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-primary underline-offset-4 hover:underline" rel="noopener noreferrer" target="_blank">
                        Buka lokasi di peta
                        <span aria-hidden="true">&rarr;</span>
                    </a>
                @else
                    <p class="mt-6 text-sm text-ink-muted">{{ $location['map_note'] ?? 'Koordinat dan tautan peta belum disahkan.' }}</p>
                @endif
            </div>

            <div>
                <h2 class="font-display text-2xl font-bold text-brand-navy">{{ $channelsNote['heading'] ?? 'Kanal resmi' }}</h2>
                @if (filled($channelsNote['body'] ?? null))
                    <p class="mt-3 text-sm leading-relaxed text-ink-muted">{{ $channelsNote['body'] }}</p>
                @endif

                <ul class="mt-6 space-y-3">
                    @if ($email)
                        <li>
                            <a href="mailto:{{ $email }}" class="flex items-center justify-between rounded-lg border border-line p-4 transition-colors hover:border-brand-primary">
                                <span>
                                    <span class="block text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">Email</span>
                                    <span class="mt-1 block text-sm font-medium text-brand-navy">{{ $email }}</span>
                                </span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endif
                    @if ($phone)
                        <li>
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="flex items-center justify-between rounded-lg border border-line p-4 transition-colors hover:border-brand-primary">
                                <span>
                                    <span class="block text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">Telepon</span>
                                    <span class="mt-1 block text-sm font-medium text-brand-navy">{{ $phone }}</span>
                                </span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endif
                    @if ($whatsapp)
                        <li>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="flex items-center justify-between rounded-lg border border-line p-4 transition-colors hover:border-brand-primary" rel="noopener noreferrer" target="_blank">
                                <span>
                                    <span class="block text-xs font-semibold uppercase tracking-[0.12em] text-ink-muted">WhatsApp</span>
                                    <span class="mt-1 block text-sm font-medium text-brand-navy">{{ $whatsapp }}</span>
                                </span>
                                <span aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endif
                </ul>

                @if (! $email && ! $phone && ! $whatsapp)
                    <div class="mt-6 rounded-lg border border-dashed border-line bg-surface-mist p-6 text-sm leading-relaxed text-ink-muted">
                        Kanal kontak resmi belum tersedia. Informasi akan diperbarui setelah dikonfirmasi perusahaan.
                    </div>
                @endif
            </div>
        </div>
    </section>
</x-layouts.app>
