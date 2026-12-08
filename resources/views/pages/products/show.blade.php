@push('head')
    <script type="application/ld+json" @if (isset($cspNonce)) nonce="{{ $cspNonce }}" @endif>
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            '@id' => url()->current().'#product',
            'name' => $translation->name,
            'description' => $translation->description,
            'image' => [asset('images/terraqua/udang-closeup.webp')],
            'url' => url()->current(),
            'brand' => ['@type' => 'Brand', 'name' => 'Terraqua'],
            'manufacturer' => ['@id' => url('/').'/#organization'],
            'category' => 'Frozen shrimp',
            'countryOfOrigin' => ['@type' => 'Country', 'name' => 'Indonesia'],
            'additionalProperty' => collect($translation->specifications ?? [])->map(fn (array $spec): array => [
                '@type' => 'PropertyValue',
                'name' => $spec['label'] ?? '',
                'value' => $spec['value'] ?? '',
            ])->all(),
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endpush

<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="$translation->name"
        :intro="$translation->description"
        :eyebrow="__('site.product_detail')"
        :current="$translation->name"
    />

    <section class="section">
        <div class="container-page grid gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-20">
            <div data-reveal>
                @if (filled($translation->description))
                    <p class="text-base leading-relaxed text-ink-muted sm:text-lg">{{ $translation->description }}</p>
                @endif

                @if (! empty($translation->specifications))
                    <h2 class="mt-10 font-display text-xl font-semibold text-brand-navy">{{ __('site.specifications') }}</h2>
                    <dl class="mt-4 divide-y divide-line border-y border-line">
                        @foreach ($translation->specifications as $spec)
                            <div class="flex items-start justify-between gap-6 py-3 text-sm">
                                <dt class="font-medium text-ink">{{ $spec['label'] ?? '' }}</dt>
                                <dd class="text-right text-ink-muted">{{ $spec['value'] ?? '' }}</dd>
                            </div>
                        @endforeach
                    </dl>
                @endif
            </div>

            <aside class="h-fit rounded border border-line bg-surface-mist p-6" data-reveal style="--reveal-delay: 90ms">
                <dl class="space-y-4 text-sm">
                    @if ($product->species)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.species') }}</dt>
                            <dd class="mt-1 text-ink">{{ $product->species }}</dd>
                        </div>
                    @endif
                    @if ($product->origin)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.origin_label') }}</dt>
                            <dd class="mt-1 text-ink">{{ $product->origin }}</dd>
                        </div>
                    @endif
                    @if ($translation->size_note)
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.size_note') }}</dt>
                            <dd class="mt-1 text-ink">{{ $translation->size_note }}</dd>
                        </div>
                    @endif
                </dl>
                <a href="{{ route('partnership', ['product' => $translation->slug]) }}" class="btn-primary mt-6 w-full">{{ __('site.request_quote') }}</a>
                <a href="{{ route('products.index') }}" class="link-arrow mt-4">{{ __('site.back_to_products') }}</a>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="border-t border-line bg-surface-mist">
            <div class="container-page py-16">
                <h2 class="font-display text-2xl font-bold text-brand-navy">{{ __('site.products') }}</h2>
                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @foreach ($related as $item)
                        <a href="{{ route('products.show', ['product' => $item->translation?->slug]) }}" class="rounded border border-line bg-white p-5 transition-colors hover:border-brand-teal/40">
                            <p class="text-xs uppercase tracking-[0.14em] text-brand-teal">{{ $item->translation?->size_note ?: __('site.products') }}</p>
                            <h3 class="mt-2 font-display text-lg font-semibold text-brand-navy">{{ $item->translation?->name }}</h3>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
