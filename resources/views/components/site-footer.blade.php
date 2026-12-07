@props(['settings'])

@php
    $navigation = [
        ['route' => 'home', 'label' => 'Beranda'],
        ['route' => 'about', 'label' => 'Tentang Kami'],
        ['route' => 'operations', 'label' => 'Operasional'],
        ['route' => 'technology', 'label' => 'Teknologi & Kualitas'],
        ['route' => 'sustainability', 'label' => 'Keberlanjutan'],
        ['route' => 'gallery', 'label' => 'Galeri'],
        ['route' => 'contact', 'label' => 'Kontak'],
    ];
    $address = $settings->contact('address');
    $email = $settings->contact('email');
    $phone = $settings->contact('phone');
    $whatsapp = $settings->contact('whatsapp');
    $socialLinks = collect($settings->social_links ?? [])->filter(fn ($link) => filled($link['url'] ?? null));
@endphp

<footer class="bg-brand-navy text-white">
    <div class="mx-auto grid max-w-[80rem] gap-12 px-5 py-16 sm:px-8 lg:grid-cols-4 lg:px-12">
        <div class="lg:col-span-2">
            <span class="font-display text-xl font-bold tracking-[0.18em]">TERRAQUA</span>
            <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/75">
                {{ $settings->footerText('note') ?? 'PT Terraqua Alam Nusantara — budidaya udang di Membalong, Pulau Belitung.' }}
            </p>
            @if ($address)
                <p class="mt-4 text-sm text-white/75">{{ $address }}</p>
            @endif

            @if ($socialLinks->isNotEmpty())
                <ul class="mt-6 flex flex-wrap gap-4 text-sm">
                    @foreach ($socialLinks as $link)
                        <li>
                            <a href="{{ $link['url'] }}" class="text-white/80 underline-offset-4 hover:text-white hover:underline" rel="noopener noreferrer" target="_blank">
                                {{ $link['label'] ?? 'Sosial media' }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <nav aria-label="Navigasi footer">
            <h2 class="text-sm font-semibold uppercase tracking-[0.12em] text-white/60">Navigasi</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @foreach ($navigation as $item)
                    <li>
                        <a href="{{ route($item['route']) }}" class="text-white/80 underline-offset-4 hover:text-white hover:underline">
                            {{ $item['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div>
            <h2 class="text-sm font-semibold uppercase tracking-[0.12em] text-white/60">Kontak</h2>
            <ul class="mt-4 space-y-2 text-sm">
                @if ($email)
                    <li><a href="mailto:{{ $email }}" class="text-white/80 underline-offset-4 hover:text-white hover:underline">{{ $email }}</a></li>
                @endif
                @if ($phone)
                    <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="text-white/80 underline-offset-4 hover:text-white hover:underline">{{ $phone }}</a></li>
                @endif
                @if ($whatsapp)
                    <li>
                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $whatsapp) }}" class="text-white/80 underline-offset-4 hover:text-white hover:underline" rel="noopener noreferrer" target="_blank">
                            WhatsApp
                        </a>
                    </li>
                @endif
                @if (! $email && ! $phone && ! $whatsapp)
                    <li class="text-white/60">Kanal resmi sedang dikonfirmasi.</li>
                @endif
                <li class="pt-2">
                    <a href="{{ route('privacy') }}" class="text-white/80 underline-offset-4 hover:text-white hover:underline">Kebijakan Privasi</a>
                </li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/15">
        <div class="mx-auto flex max-w-[80rem] flex-col gap-2 px-5 py-6 text-xs text-white/60 sm:flex-row sm:items-center sm:justify-between sm:px-8 lg:px-12">
            <p>&copy; {{ now()->year }} {{ $settings->site_name }}. Seluruh hak dilindungi.</p>
            <p>Membalong, Pulau Belitung, Indonesia</p>
        </div>
    </div>
</footer>
