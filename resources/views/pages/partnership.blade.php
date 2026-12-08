<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="__('site.partnership')"
        :intro="__('site.partnership_intro')"
        :eyebrow="__('site.partnership')"
        :current="__('site.partnership')"
    />

    <section class="section">
        <div class="container-page grid gap-12 lg:grid-cols-[1fr_20rem] lg:gap-20">
            <div class="profile-card p-5 sm:p-8">
                <x-inquiry-form :$selectedProduct :$products :$types :$idempotencyKey />
            </div>

            <aside class="h-fit rounded border border-line bg-surface-mist p-6 text-sm text-ink-muted">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.partnership') }}</p>
                <p class="mt-3 leading-relaxed">{{ __('site.partnership_intro') }}</p>
                <p class="mt-6 text-xs leading-relaxed">{{ __('site.form_note') }}</p>
            </aside>
        </div>
    </section>
</x-layouts.app>
