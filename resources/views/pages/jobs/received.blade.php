<x-layouts.app :settings="$settings" :title="$title" :meta-robots="'noindex, follow'" :alternates="$alternates">
    <section class="section">
        <div class="container-page">
            <div class="mx-auto max-w-2xl rounded border border-line bg-white p-8 text-center shadow-card sm:p-12">
                <h1 class="font-display text-3xl font-bold text-brand-navy">{{ __('site.application_received') }}</h1>
                <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ __('site.application_received_body') }}</p>
                <div class="mt-8 rounded border border-line bg-surface-mist p-4">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.reference_label') }}</p>
                    <p class="mt-1 font-mono text-lg font-bold text-brand-navy">{{ $reference }}</p>
                </div>
                <a href="{{ route('home') }}" class="btn-primary mt-8">{{ __('site.back_home') }}</a>
            </div>
        </div>
    </section>
</x-layouts.app>
