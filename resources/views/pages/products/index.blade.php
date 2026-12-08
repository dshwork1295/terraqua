<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="$title"
        :intro="$metaDescription"
        photo="udang-closeup.webp"
        :parent="$isVannameiPage ? 'business' : null"
        :eyebrow="__('site.products')"
        :current="$title"
    />

    <section class="section">
        <div class="container-page">
            @if ($products->isNotEmpty())
                <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($products as $product)
                        @php($translation = $product->translation)
                        <article class="profile-card p-6" data-reveal style="--reveal-delay: {{ $loop->index * 70 }}ms">
                            <div class="flex items-center justify-between gap-3">
                                <span class="eyebrow">{{ $translation?->size_note ?: __('site.products') }}</span>
                                @if ($product->origin)
                                    <span class="text-xs text-ink-muted">{{ $product->origin }}</span>
                                @endif
                            </div>
                            <h2 class="mt-4 font-display text-xl font-semibold text-brand-navy">
                                <a href="{{ route('products.show', ['product' => $translation?->slug]) }}" class="transition-colors hover:text-brand-primary">
                                    {{ $translation?->name }}
                                </a>
                            </h2>
                            @if ($translation?->description)
                                <p class="mt-3 flex-1 text-sm leading-relaxed text-ink-muted">{{ $translation->description }}</p>
                            @endif
                            <a href="{{ route('products.show', ['product' => $translation?->slug]) }}" class="link-arrow mt-6">
                                {{ __('site.product_detail') }}
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-5-5l5 5-5 5" />
                                </svg>
                            </a>
                        </article>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-ink-muted">{{ __('site.no_results') }}</p>
            @endif
        </div>
    </section>

    <x-cta-banner
        :heading="__('site.cta_work_together')"
        :body="__('site.cta_work_body')"
        :label="__('site.contact_us')"
        :url="route('contact')"
    />
</x-layouts.app>
