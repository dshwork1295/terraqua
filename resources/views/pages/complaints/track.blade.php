<x-layouts.app :settings="$settings" :title="$title" :meta-robots="'noindex, follow'" :alternates="$alternates">
    <x-page-hero
        :title="__('site.track_complaint')"
        :intro="__('site.track_hint')"
        :eyebrow="__('site.track_complaint')"
        :current="__('site.track_complaint')"
    />

    <section class="section">
        <div class="container-page mx-auto max-w-2xl">
            <form method="POST" action="{{ route('complaints.track.submit') }}" class="space-y-4 rounded border border-line bg-white p-6">
                @csrf
                <div>
                    <label for="ticket" class="mb-1 block text-sm font-medium text-ink">{{ __('site.ticket_number') }}</label>
                    <input id="ticket" name="ticket" type="text" required maxlength="40" value="{{ old('ticket') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                </div>
                <div>
                    <label for="code" class="mb-1 block text-sm font-medium text-ink">{{ __('site.access_code') }}</label>
                    <input id="code" name="code" type="text" required maxlength="80" value="{{ old('code') }}" class="min-h-11 w-full rounded border border-line px-3 font-mono text-sm">
                </div>
                @if (! empty($error))
                    <p class="rounded border border-danger/30 bg-danger/5 p-3 text-sm text-danger" role="alert">{{ $error }}</p>
                @endif
                <button type="submit" class="btn-primary">{{ __('site.track') }}</button>
            </form>

            @if ($complaint)
                <div class="mt-8 rounded border border-line bg-white p-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.ticket_number') }}</p>
                    <p class="mt-1 font-mono text-lg font-bold text-brand-navy">{{ $complaint->ticket_number }}</p>

                    <p class="mt-5 text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.complaint_status') }}</p>
                    <p class="mt-1 inline-flex rounded bg-brand-primary/10 px-3 py-1 text-sm font-semibold text-brand-primary">
                        {{ $complaint->status->publicLabel(app()->getLocale()) }}
                    </p>

                    <div class="mt-6 space-y-4">
                        @forelse ($events as $event)
                            <div class="rounded border border-line bg-surface-mist p-4">
                                <p class="text-xs text-ink-muted">{{ $event->created_at->setTimezone(config('app.display_timezone'))->translatedFormat('d M Y H:i') }}</p>
                                <p class="mt-2 text-sm leading-relaxed text-ink">{{ $event->public_response }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-ink-muted">{{ __('site.no_public_response') }}</p>
                        @endforelse
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-layouts.app>
