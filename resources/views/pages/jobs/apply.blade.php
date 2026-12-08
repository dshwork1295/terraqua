<x-layouts.app :settings="$settings" :title="$title" :meta-robots="'noindex, follow'" :alternates="$alternates">
    <x-page-hero
        :title="__('site.apply_position').' — '.$translation->title"
        :intro="$translation->summary"
        :eyebrow="$vacancy->department.' · '.$vacancy->location"
        :current="$translation->title"
    />

    <section class="section">
        <div class="container-page mx-auto max-w-2xl">
            <form method="POST" action="{{ route('jobs.store', ['slug' => $translation->slug]) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                <input type="text" name="website" value="" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                @if ($errors->any())
                    <div class="rounded border border-danger/30 bg-danger/5 p-4 text-sm text-danger" role="alert">
                        {{ __('site.form_error') }}
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="full_name" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_name') }}</label>
                        <input id="full_name" name="full_name" type="text" required minlength="2" maxlength="100" value="{{ old('full_name') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_email') }}</label>
                        <input id="email" name="email" type="email" required maxlength="254" value="{{ old('email') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                    <div>
                        <label for="phone" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_phone') }}</label>
                        <input id="phone" name="phone" type="tel" required maxlength="20" value="{{ old('phone') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                    <div>
                        <label for="domicile" class="mb-1 block text-sm font-medium text-ink">{{ __('site.domicile') }}</label>
                        <input id="domicile" name="domicile" type="text" maxlength="100" value="{{ old('domicile') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                </div>

                <div>
                    <label for="experience" class="mb-1 block text-sm font-medium text-ink">{{ __('site.experience') }}</label>
                    <textarea id="experience" name="experience" rows="4" maxlength="1000" class="w-full rounded border border-line px-3 py-2 text-sm">{{ old('experience') }}</textarea>
                </div>

                <div>
                    <label for="cv" class="mb-1 block text-sm font-medium text-ink">{{ __('site.cv') }}</label>
                    <input id="cv" name="cv" type="file" accept=".pdf" required class="block w-full text-sm text-ink-muted">
                </div>

                <div>
                    <label for="cover_letter" class="mb-1 block text-sm font-medium text-ink">{{ __('site.cover_letter') }} ({{ __('site.optional') }})</label>
                    <textarea id="cover_letter" name="cover_letter" rows="5" maxlength="2000" class="w-full rounded border border-line px-3 py-2 text-sm">{{ old('cover_letter') }}</textarea>
                </div>

                <label class="flex items-start gap-3 text-sm text-ink-muted">
                    <input type="checkbox" name="privacy" value="1" required class="mt-1 size-4 rounded border-line" @checked(old('privacy'))>
                    <span>
                        {{ __('site.complaint_privacy') }}
                        <a href="{{ route('privacy') }}" class="font-medium text-brand-primary underline-offset-4 hover:underline">{{ __('site.privacy_link') }}</a>
                    </span>
                </label>

                <button type="submit" class="btn-primary">{{ __('site.apply_now') }}</button>
            </form>
        </div>
    </section>
</x-layouts.app>
