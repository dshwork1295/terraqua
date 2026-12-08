<x-layouts.app :settings="$settings" :alternates="$alternates" title="{{ __('site.privacy') }} — {{ $settings->site_name }}" :meta-description="__('site.privacy_meta')">
    <x-page-hero
        :title="__('site.privacy')"
        :intro="__('site.privacy_intro')"
        eyebrow="Legal"
        :current="__('site.privacy')"
    />

    <section class="section">
        <div class="container-page grid gap-10 lg:grid-cols-[16rem_1fr] lg:gap-16">
            <aside class="lg:sticky lg:top-28 lg:self-start">
                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-ink-muted">Contents</p>
                <ol class="mt-4 space-y-2 text-sm">
                    @foreach ([
                        'scope' => 'Scope',
                        'data' => 'Data we process',
                        'use' => 'How we use data',
                        'sharing' => 'Sharing data',
                        'retention' => 'Retention',
                        'rights' => 'Your rights',
                        'cookies' => 'Cookies & analytics',
                        'changes' => 'Policy changes',
                        'contact-privacy' => 'Contact',
                    ] as $id => $label)
                        <li>
                            <a href="#{{ $id }}" class="inline-flex text-ink-muted transition-colors hover:text-brand-primary">{{ $label }}</a>
                        </li>
                    @endforeach
                </ol>
            </aside>

            <article class="rounded border border-line bg-white p-6 shadow-card sm:p-10">
                <p class="rounded border border-focus/30 bg-focus/10 p-4 text-sm text-ink">
                    {{ __('site.privacy_draft') }}
                </p>

                <div class="prose-id mt-8">
                    <section id="scope">
                        <h2>1. Scope</h2>
                        <p class="mt-2">
                            This policy applies to the Terraqua company profile website and its forms: partnership/product
                            inquiries, complaints, and job applications. Data submitted through the forms is processed
                            to respond to those requests.
                        </p>
                    </section>

                    <section id="data">
                        <h2>2. Data we process</h2>
                        <ul class="mt-2 list-disc space-y-1 pl-5">
                            <li>Technical server data such as IP address and access time, used for security and maintenance.</li>
                            <li>Identity and contact data you submit through the forms, such as name, company, email, phone, and message.</li>
                            <li>Job application data, including the CV and supporting documents you upload.</li>
                            <li>Technical preferences required for the site to function properly.</li>
                        </ul>
                    </section>

                    <section id="use">
                        <h2>3. How we use data</h2>
                        <p class="mt-2">
                            Data is used to answer inquiries, keep the site secure, and meet operational obligations.
                            Data is not sold or used for marketing without consent.
                        </p>
                    </section>

                    <section id="sharing">
                        <h2>4. Sharing data</h2>
                        <p class="mt-2">
                            Data is shared only with parties supporting site operations or where required by law, with
                            restrictions appropriate to the purpose.
                        </p>
                    </section>

                    <section id="retention">
                        <h2>5. Retention</h2>
                        <p class="mt-2">
                            Retention periods follow the policy set by the company. Data that is no longer needed will
                            be deleted or anonymised according to the applicable procedure.
                        </p>
                    </section>

                    <section id="rights">
                        <h2>6. Your rights</h2>
                        <p class="mt-2">
                            You may request information, correction, or deletion of your data through the official
                            channels listed on the Contact page. Requests are verified before processing.
                        </p>
                    </section>

                    <section id="cookies">
                        <h2>7. Cookies and analytics</h2>
                        <p class="mt-2">
                            Analytics is not enabled in this release. If it is enabled later, appropriate notice and
                            choices will be added before measurement begins.
                        </p>
                    </section>

                    <section id="changes">
                        <h2>8. Policy changes</h2>
                        <p class="mt-2">
                            Material changes will be shown on this page together with the update date.
                        </p>
                    </section>

                    <section id="contact-privacy">
                        <h2>9. Contact</h2>
                        <p class="mt-2">
                            Privacy questions can be sent through the official channels on the
                            <a href="{{ route('contact') }}">Contact</a> page.
                        </p>
                    </section>
                </div>
            </article>
        </div>
    </section>
</x-layouts.app>
