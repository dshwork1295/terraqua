<x-layouts.app :settings="$settings" :title="$title" :meta-robots="'noindex, follow'" :alternates="$alternates">
    <section class="section">
        <div class="container-page">
            <div class="mx-auto max-w-2xl rounded border border-line bg-white p-8 shadow-card sm:p-12">
                <h1 class="font-display text-3xl font-bold text-brand-navy">{{ __('site.complaint_received') }}</h1>
                <p class="mt-4 text-base leading-relaxed text-ink-muted">{{ __('site.complaint_received_body') }}</p>

                <dl class="mt-8 space-y-4 rounded border border-line bg-surface-mist p-5">
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.ticket_number') }}</dt>
                        <dd class="mt-1 font-mono text-lg font-bold text-brand-navy">{{ $ticket }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.access_code') }}</dt>
                        <dd class="mt-1 break-all font-mono text-sm text-ink">{{ $code }}</dd>
                    </div>
                </dl>

                <p class="mt-4 rounded border border-focus/30 bg-focus/10 p-4 text-sm text-ink">{{ __('site.save_code_warning') }}</p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('complaints.track') }}" class="btn-primary">{{ __('site.go_to_tracking') }}</a>
                    <a href="{{ route('home') }}" class="btn-secondary">{{ __('site.back_home') }}</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
