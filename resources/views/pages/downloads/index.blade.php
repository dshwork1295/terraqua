<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="__('site.downloads')"
        :intro="__('site.downloads_intro')"
        :eyebrow="__('site.downloads')"
        :current="__('site.downloads')"
    />

    <section class="section">
        <div class="container-page">
            @if ($documents->isNotEmpty())
                <ul class="divide-y divide-line rounded border border-line bg-white">
                    @foreach ($documents as $document)
                        <li class="flex flex-col gap-3 p-5 sm:flex-row sm:items-center sm:justify-between" data-reveal>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-teal">{{ $document->category ?: __('site.documents') }}</p>
                                <h2 class="mt-1 font-display text-lg font-semibold text-brand-navy">{{ $document->title }}</h2>
                                <p class="mt-1 text-xs text-ink-muted">
                                    {{ __('site.version') }} {{ $document->version }}
                                    @if ($document->effective_date)
                                        · {{ $document->effective_date->translatedFormat('d M Y') }}
                                    @endif
                                    · {{ \Illuminate\Support\Number::fileSize($document->size_bytes) }}
                                </p>
                            </div>
                            <a href="{{ route('downloads.download', ['document' => $document->id]) }}" class="btn-secondary shrink-0">
                                {{ __('site.download') }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="rounded border border-dashed border-line bg-surface-mist p-8 text-sm text-ink-muted">{{ __('site.no_documents') }}</p>
            @endif
        </div>
    </section>
</x-layouts.app>
