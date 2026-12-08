<x-layouts.app :settings="$settings" :title="__('profile.business')" :meta-title="__('profile.business_title').' — '.$settings->site_name" :meta-description="__('profile.business_meta')" :alternates="$alternates">
    <x-page-hero
        :title="__('profile.business_title')"
        :intro="__('profile.business_intro')"
        :eyebrow="__('profile.business')"
        :current="__('profile.business')"
        photo="membalong-panorama.webp"
    />

    <section class="section">
        <div class="container-page">
            <div class="grid items-center gap-8 md:grid-cols-2 lg:gap-16">
                <div data-reveal>
                    <h2 class="story-title profile-rule">{{ __('profile.overview') }}</h2>
                    <p class="mt-4 max-w-xl text-base leading-relaxed text-ink-muted sm:text-lg">{{ __('profile.overview_body') }}</p>
                    <a href="{{ route('business.operations') }}" class="btn-secondary mt-6 rounded-full">
                        {{ __('profile.pillars.operations.title') }} <span aria-hidden="true">→</span>
                    </a>
                </div>
                <div class="story-image" data-reveal>
                    <img src="{{ asset('images/terraqua/udang-closeup.webp') }}" alt="{{ __('site.shrimp_image_alt') }}" width="832" height="1264" loading="lazy" decoding="async" class="aspect-[16/9] w-full rounded-xl object-cover object-[50%_39%]">
                </div>
            </div>
            <div class="mt-10 sm:mt-14">
                <x-business-cards show-icons />
            </div>
            <div class="mt-10 grid items-center gap-7 rounded-xl bg-surface-mist px-6 py-8 sm:mt-14 sm:px-8 lg:grid-cols-[1fr_1.3fr]" data-reveal>
                <div>
                    <p class="profile-label">{{ __('profile.impact') }}</p>
                    <h2 class="mt-3 text-2xl font-bold sm:text-3xl">{{ __('profile.impact_title') }}</h2>
                    <p class="mt-3 max-w-md text-sm leading-relaxed text-ink-muted">{{ __('profile.impact_body') }}</p>
                    <a href="{{ route('sustainability') }}" class="link-arrow mt-4">{{ __('site.sustainability') }} <span aria-hidden="true">→</span></a>
                </div>
                <ul class="grid gap-4 sm:grid-cols-3">
                    @foreach (['leaf' => 'impact_water', 'shield' => 'impact_biosecurity', 'people' => 'impact_partnership'] as $icon => $label)
                        <li class="flex items-center gap-4 border-l border-brand-blue/30 pl-4 text-sm font-semibold text-brand-navy sm:flex-col sm:justify-center sm:px-3 sm:py-2 sm:text-center">
                            <x-profile-icon :name="$icon" class="size-8 shrink-0 text-brand-primary" />
                            {{ __('profile.'.$label) }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <x-cta-banner :heading="__('profile.partner_title')" :body="__('profile.partner_body')" :label="__('profile.partner_action')" :url="route('partnership')" photo="kolam-aerator.webp" />
</x-layouts.app>
