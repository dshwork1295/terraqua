@props(['items' => [], 'showIcons' => false])

@php
    $pillars = [
        'operations' => ['image' => 'hero-tambak.webp', 'legacy' => '/operations', 'width' => 1362, 'height' => 588, 'icon' => 'pond'],
        'technology' => ['image' => 'kolam-aerator.webp', 'legacy' => '/technology', 'width' => 1800, 'height' => 390, 'icon' => 'shield'],
        'vannamei' => ['image' => 'udang-closeup.webp', 'legacy' => '/business/products', 'width' => 832, 'height' => 1264, 'icon' => 'shrimp'],
    ];
@endphp

<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($pillars as $key => $pillar)
        @php($item = collect($items)->firstWhere('url', $pillar['legacy']))
        @php($title = $item['title'] ?? __("profile.pillars.{$key}.title"))
        <a href="{{ route('business.'.$key) }}" class="profile-card group" data-reveal>
            <div class="overflow-hidden">
                <img src="{{ asset('images/terraqua/'.$pillar['image']) }}" alt="{{ $title }}" loading="lazy" decoding="async" width="{{ $pillar['width'] }}" height="{{ $pillar['height'] }}" class="aspect-[16/9] w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
            </div>
            <div class="relative flex flex-1 flex-col items-start px-5 pt-5 pb-6 sm:px-6">
                @if ($showIcons)
                    <span class="-mt-11 mb-3 grid size-12 place-items-center rounded-full border-2 border-white bg-brand-primary text-white">
                        <x-profile-icon :name="$pillar['icon']" />
                    </span>
                @endif
                <h3 class="text-lg font-bold sm:text-xl">{{ $title }}</h3>
                <p class="mt-2 text-sm leading-relaxed text-ink-muted">{{ $item['body'] ?? __("profile.pillars.{$key}.body") }}</p>
                <span class="link-arrow mt-auto pt-4">{{ __('profile.learn_more') }} <span aria-hidden="true">→</span></span>
            </div>
        </a>
    @endforeach
</div>
