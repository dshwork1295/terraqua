<x-layouts.app :settings="$settings" :translation="$translation" :preview="$preview ?? false" :alternates="$alternates ?? []">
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
        photo="kolam-hijau.webp"
        :title="$hero['title'] ?? 'Kontak'"
        :intro="$hero['intro'] ?? null"
        :eyebrow="__('site.contact_eyebrow')"
        :current="$hero['title'] ?? __('site.contact')"
    />

    <section class="section">
        <div class="container-page grid gap-8 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
            <div id="inquiry" class="profile-card self-start p-5 sm:p-8 lg:order-last" tabindex="-1" data-reveal>
                <h2 class="mb-5 text-2xl font-bold">{{ __('profile.inquiry') }}</h2>
                <x-inquiry-form :label="__('profile.inquiry')" />
            </div>

            <div data-reveal>
                <p class="eyebrow">{{ __('site.location') }}</p>
                <h2 class="mt-4 font-display text-3xl font-bold tracking-tight text-brand-navy sm:text-4xl">{{ $location['heading'] ?? 'Lokasi tambak' }}</h2>
                @if (filled($location['body'] ?? null))
                    <p class="mt-4 text-base leading-relaxed text-ink-muted sm:text-lg">{{ $location['body'] }}</p>
                @endif

                @if ($address)
                    <div class="mt-8 rounded border border-line bg-surface-mist p-6">
                        <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">{{ __('site.address') }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink">{{ $address }}</p>
                    </div>
                @endif

                @if ($officeHours)
                    <p class="mt-4 inline-flex items-center gap-2 rounded-full border border-line px-4 py-2 text-sm text-ink-muted">
                        <svg class="size-4 text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                            <circle cx="12" cy="12" r="9" />
                            <path stroke-linecap="round" d="M12 7v5l3 2" />
                        </svg>
                        {{ __('site.hours') }}: {{ $officeHours }}
                    </p>
                @endif

                @if ($mapEmbedUrl)
                    <div class="mt-8 overflow-hidden rounded border border-line bg-surface-mist">
                        <iframe
                            src="{{ $mapEmbedUrl }}"
                            title="Peta lokasi Terraqua"
                            class="aspect-[4/3] w-full"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                        ></iframe>
                    </div>
                    @if ($mapUrl)
                        <a href="{{ $mapUrl }}" class="link-arrow mt-4" rel="noopener noreferrer" target="_blank">
                            {{ __('site.open_map') }}
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                            </svg>
                        </a>
                    @endif
                @elseif ($mapUrl)
                    <a href="{{ $mapUrl }}" class="link-arrow mt-8" rel="noopener noreferrer" target="_blank">
                        {{ __('site.open_map') }}
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8" />
                        </svg>
                    </a>
                @else
                    <div class="relative mt-8 rounded border border-line bg-surface-mist p-8 text-center">
                        <span class="mx-auto flex size-12 items-center justify-center rounded-full border border-line bg-white">
                            <svg class="size-5 text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-5.1 7-11a7 7 0 10-14 0c0 5.9 7 11 7 11z" />
                                <circle cx="12" cy="10" r="2.5" />
                            </svg>
                        </span>
                        <p class="mt-4 text-sm text-ink-muted">{{ $location['map_note'] ?? 'Koordinat dan tautan peta belum disahkan.' }}</p>
                    </div>
                @endif

                <div class="mt-8 border-t border-line pt-7">
                    <h2 class="text-xl font-bold text-brand-navy sm:text-2xl">{{ $channelsNote['heading'] ?? __('site.official_channels') }}</h2>
                    @if (($email || $phone || $whatsapp) && filled($channelsNote['body'] ?? null))
                        <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ $channelsNote['body'] }}</p>
                    @endif

                    <ul class="mt-8 space-y-3">
                        @if ($email)
                            <li>
                                <a href="mailto:{{ $email }}" class="group flex items-center gap-4 rounded border border-line bg-white p-5 transition duration-300 hover:-translate-y-0.5 hover:border-brand-teal/30 hover:shadow-card">
                                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-teal/10 text-brand-teal">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <rect x="3" y="5" width="18" height="14" rx="2" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.5 7l8.5 6 8.5-6" />
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">Email</span>
                                        <span class="mt-0.5 block truncate text-sm font-medium text-brand-navy">{{ $email }}</span>
                                    </span>
                                    <svg class="size-4 text-ink-muted transition-transform duration-300 group-hover:translate-x-1 group-hover:text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                    </svg>
                                </a>
                            </li>
                        @endif
                        @if ($phone)
                            <li>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="group flex items-center gap-4 rounded border border-line bg-white p-5 transition duration-300 hover:-translate-y-0.5 hover:border-brand-teal/30 hover:shadow-card">
                                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-brand-primary/5 text-brand-primary">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.5C4 5.1 5.1 4 6.5 4h1.2c.6 0 1.1.4 1.3 1l.8 2.7c.1.5 0 1-.4 1.3l-1.1.9a12 12 0 005.8 5.8l.9-1.1c.3-.4.8-.5 1.3-.4l2.7.8c.6.2 1 .7 1 1.3v1.2c0 1.4-1.1 2.5-2.5 2.5A15.5 15.5 0 014 6.5z" />
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">{{ __('site.phone') }}</span>
                                        <span class="mt-0.5 block text-sm font-medium text-brand-navy">{{ $phone }}</span>
                                    </span>
                                    <svg class="size-4 text-ink-muted transition-transform duration-300 group-hover:translate-x-1 group-hover:text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                    </svg>
                                </a>
                            </li>
                        @endif
                        @if ($whatsapp)
                            <li>
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="group flex items-center gap-4 rounded border border-line bg-white p-5 transition duration-300 hover:-translate-y-0.5 hover:border-brand-teal/30 hover:shadow-card" rel="noopener noreferrer" target="_blank">
                                    <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-success/10 text-success">
                                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h8M8 14h5M12 21a9 9 0 10-7.8-4.5L3 21l4.5-1.2A9 9 0 0012 21z" />
                                        </svg>
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-[11px] font-semibold uppercase tracking-[0.16em] text-ink-muted">WhatsApp</span>
                                        <span class="mt-0.5 block text-sm font-medium text-brand-navy">{{ $whatsapp }}</span>
                                    </span>
                                    <svg class="size-4 text-ink-muted transition-transform duration-300 group-hover:translate-x-1 group-hover:text-brand-teal" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                    </svg>
                                </a>
                            </li>
                        @endif
                    </ul>

                    @if (! $email && ! $phone && ! $whatsapp)
                        <div class="mt-4 rounded-lg bg-surface-mist p-4">
                            <p class="text-sm leading-relaxed text-ink-muted">
                                {{ __('site.channels_pending') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </section>
</x-layouts.app>
