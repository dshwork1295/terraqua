@props(['settings'])

@php
    $isEnglish = app()->getLocale() === 'en';

    $navigation = [
        ['route' => 'home', 'label' => $isEnglish ? 'Home' : 'Beranda'],
        ['route' => 'about', 'label' => $isEnglish ? 'About Us' : 'Tentang Kami'],
        ['route' => 'operations', 'label' => $isEnglish ? 'Operations' : 'Operasional'],
        ['route' => 'technology', 'label' => $isEnglish ? 'Technology & Quality' : 'Teknologi & Kualitas'],
        ['route' => 'sustainability', 'label' => $isEnglish ? 'Sustainability' : 'Keberlanjutan'],
        ['route' => 'products.index', 'label' => $isEnglish ? 'Products' : 'Produk'],
        ['route' => 'news.index', 'label' => $isEnglish ? 'News' : 'Berita'],
        ['route' => 'downloads.index', 'label' => $isEnglish ? 'Downloads' : 'Unduhan'],
        ['route' => 'complaints.create', 'label' => $isEnglish ? 'Complaints' : 'Pengaduan'],
        ['route' => 'jobs.index', 'label' => $isEnglish ? 'Careers' : 'Karier'],
        ['route' => 'gallery', 'label' => $isEnglish ? 'Gallery' : 'Galeri'],
        ['route' => 'partnership', 'label' => $isEnglish ? 'Partnership' : 'Kemitraan'],
        ['route' => 'contact', 'label' => $isEnglish ? 'Contact' : 'Kontak'],
    ];
    $address = $settings->contact('address');
    $email = $settings->contact('email');
    $phone = $settings->contact('phone');
    $whatsapp = $settings->contact('whatsapp');
    $socialLinks = collect($settings->social_links ?? [])->filter(fn ($link) => filled($link['url'] ?? null));
@endphp

<footer class="bg-brand-navy text-white">
    <div class="container-page py-16 lg:py-20">
        <div class="grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="font-display text-xl font-extrabold tracking-[0.22em]">TERRAQUA</span>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/70">
                    {{ $settings->footerText('note') ?? ($isEnglish ? 'PT Terraqua Alam Nusantara — shrimp farming in Membalong, Belitung Island.' : 'PT Terraqua Alam Nusantara — budidaya udang di Membalong, Pulau Belitung.') }}
                </p>
                @if ($address)
                    <p class="mt-4 max-w-sm text-sm text-white/65">{{ $address }}</p>
                @endif
                <p class="mt-6 text-xs uppercase tracking-[0.16em] text-white/60">Membalong · {{ $isEnglish ? 'Belitung Island' : 'Pulau Belitung' }}</p>

                @if ($socialLinks->isNotEmpty())
                    <ul class="mt-8 flex flex-wrap gap-2">
                        @foreach ($socialLinks as $link)
                            <li>
                                <a href="{{ $link['url'] }}" class="inline-flex rounded-md border border-white/15 px-4 py-2 text-xs font-medium text-white/75 transition-colors hover:border-white/40 hover:text-white" rel="noopener noreferrer" target="_blank">
                                    {{ $link['label'] ?? 'Sosial media' }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <nav aria-label="Navigasi footer" class="lg:col-span-3">
                <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-white/60">{{ __('site.navigation') }}</h2>
                <ul class="mt-5 grid grid-cols-1 gap-2.5 text-sm sm:grid-cols-2 lg:grid-cols-1">
                    @foreach ($navigation as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="text-white/70 transition-colors hover:text-brand-cyan">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="lg:col-span-4">
                <h2 class="text-xs font-semibold uppercase tracking-[0.16em] text-white/60">{{ __('site.contact') }}</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @if ($email)
                        <li><a href="mailto:{{ $email }}" class="text-white/70 transition-colors hover:text-brand-cyan">{{ $email }}</a></li>
                    @endif
                    @if ($phone)
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-white/70 transition-colors hover:text-brand-cyan">{{ $phone }}</a></li>
                    @endif
                    @if ($whatsapp)
                        <li>
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="text-white/70 transition-colors hover:text-brand-cyan" rel="noopener noreferrer" target="_blank">
                                WhatsApp
                            </a>
                        </li>
                    @endif
                    @if (! $email && ! $phone && ! $whatsapp)
                        <li class="text-white/65">{{ __('site.channels_pending_short') }}</li>
                    @endif
                    <li>
                        <a href="{{ route('privacy') }}" class="text-white/70 transition-colors hover:text-brand-cyan">{{ __('site.privacy') }}</a>
                    </li>
                </ul>

                <a href="#top" class="mt-8 inline-flex items-center gap-2 text-xs font-semibold uppercase tracking-[0.16em] text-white/60 transition-colors hover:text-white">
                    {{ __('site.back_to_top') }}
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19V5m-6 6l6-6 6 6" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="mt-14 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/60 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ $settings->site_name }}. {{ __('site.rights') }}</p>
            <p>PT Terraqua Alam Nusantara</p>
        </div>
    </div>
</footer>
