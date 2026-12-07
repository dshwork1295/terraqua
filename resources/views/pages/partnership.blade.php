<x-layouts.app :settings="$settings" :title="$title" :meta-title="$metaTitle" :meta-description="$metaDescription" :alternates="$alternates">
    <x-page-hero
        :title="__('site.partnership')"
        :intro="__('site.partnership_intro')"
        :eyebrow="__('site.partnership')"
        :current="__('site.partnership')"
    />

    <section class="section">
        <div class="container-page grid gap-12 lg:grid-cols-[1fr_20rem] lg:gap-20">
            <form method="POST" action="{{ route('partnership.store') }}" enctype="multipart/form-data" class="max-w-2xl space-y-5">
                @csrf
                <input type="hidden" name="idempotency_key" value="{{ old('idempotency_key', $idempotencyKey) }}">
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

                @if ($selectedProduct)
                    <input type="hidden" name="product_id" value="{{ $selectedProduct->product_id }}">
                    <div class="rounded border border-line bg-surface-mist p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.form_product') }}</p>
                        <p class="mt-1 text-sm font-medium text-brand-navy">{{ $selectedProduct->name }}</p>
                    </div>
                @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_name') }}</label>
                        <input id="name" name="name" type="text" required minlength="2" maxlength="100" value="{{ old('name') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                    </div>
                    <div>
                        <label for="company" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_company') }}</label>
                        <input id="company" name="company" type="text" required minlength="2" maxlength="150" value="{{ old('company') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                    </div>
                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_email') }}</label>
                        <input id="email" name="email" type="email" required maxlength="254" value="{{ old('email') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                    </div>
                    <div>
                        <label for="phone" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_phone') }}</label>
                        <input id="phone" name="phone" type="tel" maxlength="20" value="{{ old('phone') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                    </div>
                    <div>
                        <label for="partnership_type" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_type') }}</label>
                        <select id="partnership_type" name="partnership_type" required class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                            <option value="">—</option>
                            @foreach ($types as $type)
                                <option value="{{ $type->value }}" @selected(old('partnership_type') === $type->value)>{{ $type->label(app()->getLocale()) }}</option>
                            @endforeach
                        </select>
                    </div>
                    @unless ($selectedProduct)
                        <div>
                            <label for="product_id" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_product') }}</label>
                            <select id="product_id" name="product_id" class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                                <option value="">—</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->product_id }}" @selected(old('product_id') === $product->product_id)>{{ $product->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endunless
                </div>

                <div>
                    <label for="requirements" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_requirements') }} <span class="text-ink-muted">({{ __('site.optional') }})</span></label>
                    <input id="requirements" name="requirements" type="text" maxlength="300" value="{{ old('requirements') }}" class="min-h-11 w-full rounded border border-line px-3 text-sm focus:border-brand-teal focus:outline-none">
                </div>

                <div>
                    <label for="message" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_message') }}</label>
                    <textarea id="message" name="message" required minlength="10" maxlength="3000" rows="6" class="w-full rounded border border-line px-3 py-2 text-sm focus:border-brand-teal focus:outline-none">{{ old('message') }}</textarea>
                </div>

                <div>
                    <label for="proposal" class="mb-1 block text-sm font-medium text-ink">{{ __('site.form_proposal') }} ({{ __('site.optional') }})</label>
                    <input id="proposal" name="proposal" type="file" accept=".pdf" class="block w-full text-sm text-ink-muted">
                </div>

                <label class="flex items-start gap-3 text-sm text-ink-muted">
                    <input type="checkbox" name="privacy" value="1" required class="mt-1 size-4 rounded border-line" @checked(old('privacy'))>
                    <span>
                        {{ __('site.form_privacy') }}
                        <a href="{{ route('privacy') }}" class="font-medium text-brand-primary underline-offset-4 hover:underline">{{ __('site.privacy_link') }}</a>
                    </span>
                </label>

                <button type="submit" class="btn-primary">{{ __('site.submit_inquiry') }}</button>
            </form>

            <aside class="h-fit rounded border border-line bg-surface-mist p-6 text-sm text-ink-muted">
                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-ink-muted">{{ __('site.partnership') }}</p>
                <p class="mt-3 leading-relaxed">{{ __('site.partnership_intro') }}</p>
                <p class="mt-6 text-xs leading-relaxed">{{ __('site.form_note') }}</p>
            </aside>
        </div>
    </section>
</x-layouts.app>
