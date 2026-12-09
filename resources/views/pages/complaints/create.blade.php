<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :meta-robots="'noindex, follow'" :alternates="$alternates">
    <x-page-hero
        :title="__('site.complaints')"
        :intro="__('site.complaints_intro')"
        :eyebrow="__('site.complaints')"
        :current="__('site.complaints')"
    />

    <section class="section">
        <div class="container-page grid gap-12 lg:grid-cols-[1fr_20rem] lg:gap-20">
            <form method="POST" action="{{ route('complaints.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-5">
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
                        <label for="category" class="mb-1 block text-sm font-medium text-ink">{{ __('site.complaint_category') }}</label>
                        <select id="category" name="category" required class="min-h-11 w-full rounded border border-line px-3 text-sm">
                            @foreach (['lingkungan' => 'complaint_env', 'operasional' => 'complaint_ops', 'sosial' => 'complaint_social', 'lainnya' => 'complaint_other'] as $value => $key)
                                <option value="{{ $value }}" @selected(old('category') === $value)>{{ __('site.'.$key) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="occurred_on" class="mb-1 block text-sm font-medium text-ink">{{ __('site.complaint_date') }}</label>
                        <input id="occurred_on" name="occurred_on" type="date" max="{{ now()->setTimezone(config('app.display_timezone'))->toDateString() }}" value="{{ old('occurred_on') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                </div>

                <div>
                    <label for="location" class="mb-1 block text-sm font-medium text-ink">{{ __('site.complaint_location') }}</label>
                    <input id="location" name="location" type="text" required minlength="3" maxlength="250" value="{{ old('location') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-ink">{{ __('site.complaint_description') }}</label>
                    <textarea id="description" name="description" required minlength="20" maxlength="5000" rows="7" class="w-full rounded border border-line px-3 py-2 text-sm">{{ old('description') }}</textarea>
                </div>

                <label class="flex items-center gap-3 text-sm text-ink">
                    <input type="checkbox" name="anonymous" value="1" class="size-4 rounded border-line" @checked(old('anonymous'))>
                    {{ __('site.complaint_anonymous') }}
                </label>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_name') }} ({{ __('site.optional') }})</label>
                        <input id="name" name="name" type="text" maxlength="100" value="{{ old('name') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_email') }} ({{ __('site.optional') }})</label>
                        <input id="email" name="email" type="email" maxlength="254" value="{{ old('email') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm">
                    </div>
                </div>

                <div>
                    <label for="proofs" class="mb-1 block text-sm font-medium text-ink">{{ __('site.complaint_proofs') }}</label>
                    <input id="proofs" name="proofs[]" type="file" multiple accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-sm text-ink-muted">
                </div>

                <label class="flex items-start gap-3 text-sm text-ink-muted">
                    <input type="checkbox" name="privacy" value="1" required class="mt-1 size-4 rounded border-line" @checked(old('privacy'))>
                    <span>
                        {{ __('site.complaint_privacy') }}
                        <a href="{{ route('privacy') }}" class="font-medium text-brand-primary underline-offset-4 hover:underline">{{ __('site.privacy_link') }}</a>
                    </span>
                </label>

                <button type="submit" class="btn-primary">{{ __('site.submit_complaint') }}</button>
            </form>

            <aside class="h-fit rounded border border-line bg-surface-mist p-6 text-sm text-ink-muted">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.track_complaint') }}</p>
                <p class="mt-3 leading-relaxed">{{ __('site.track_hint') }}</p>
                <a href="{{ route('complaints.track') }}" class="link-arrow mt-4">{{ __('site.track_complaint') }}</a>
            </aside>
        </div>
    </section>
</x-layouts.app>
