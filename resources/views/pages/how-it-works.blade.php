<x-layout.public :pageTitle="$pageTitle ?? null">
    @php
        $steps = [['s1', 'user-check'], ['s2', 'search'], ['s3', 'gavel'], ['s4', 'timer'], ['s5', 'wallet']];
        $fees = [['commission', 'percent'], ['payment', 'credit-card'], ['withdrawal', 'truck'], ['giveUp', 'alert-triangle']];
        $faq = ['q1', 'q2', 'q3', 'q4', 'q5', 'q6'];
    @endphp
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8" x-data="{ open: 'q1' }">
        <header class="mb-10">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('howItWorks.title')"></h1>
            <p class="mt-2 text-base text-muted" x-text="$t('howItWorks.subtitle')"></p>
        </header>

        {{-- ---- Passo a passo ---- --}}
        <section>
            <h2 class="text-xl font-bold text-heading" x-text="$t('howItWorks.stepsTitle')"></h2>
            <ol class="mt-5 space-y-4">
                @foreach ($steps as $i => $step)
                    <li class="surface-card flex gap-4 rounded-2xl border p-5">
                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                            <x-icon :name="$step[1]" :size="20" />
                        </span>
                        <div class="min-w-0">
                            <p class="text-xs font-semibold tracking-wider text-brand-500 uppercase">{{ str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</p>
                            <h3 class="mt-1 font-semibold text-heading" x-text="$t('howItWorks.steps.{{ $step[0] }}.title')"></h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-muted" x-text="$t('howItWorks.steps.{{ $step[0] }}.text')"></p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- ---- Taxas e prazos ---- --}}
        <section class="mt-12">
            <h2 class="text-xl font-bold text-heading" x-text="$t('howItWorks.feesTitle')"></h2>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                @foreach ($fees as $fee)
                    <div class="surface-card min-w-0 rounded-2xl border p-5">
                        <dt class="flex items-center gap-2 font-semibold text-heading">
                            <x-icon :name="$fee[1]" :size="16" class="text-brand-500" />
                            <span x-text="$t('howItWorks.fees.{{ $fee[0] }}')"></span>
                        </dt>
                        <dd class="mt-2 text-sm text-muted" x-text="$t('howItWorks.fees.{{ $fee[0] }}Value')"></dd>
                    </div>
                @endforeach
            </dl>
        </section>

        {{-- ---- Perguntas frequentes ---- --}}
        <section class="mt-12">
            <h2 class="text-xl font-bold text-heading" x-text="$t('howItWorks.faqTitle')"></h2>
            <div class="surface-card mt-5 divide-y divide-themed overflow-hidden rounded-2xl border">
                @foreach ($faq as $key)
                    <div>
                        <button type="button" @click="open = open === '{{ $key }}' ? null : '{{ $key }}'"
                            :aria-expanded="open === '{{ $key }}'"
                            class="flex w-full items-center justify-between gap-4 px-5 py-4 text-left">
                            <span class="min-w-0 text-sm font-medium text-heading" x-text="$t('howItWorks.faq.{{ $key }}')"></span>
                            <x-ui.icon-dyn expr="open === '{{ $key }}' ? 'chevron-up' : 'chevron-down'"
                                :names="['chevron-up', 'chevron-down']" :size="18" iconClass="shrink-0 text-muted" />
                        </button>
                        <p x-show="open === '{{ $key }}'" x-collapse.duration.200ms
                            class="px-5 pb-5 text-sm leading-relaxed text-muted"
                            x-text="$t('howItWorks.faq.{{ str_replace('q', 'a', $key) }}')"></p>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- ---- Chamada final ---- --}}
        <section class="mt-12 overflow-hidden rounded-2xl bg-brand-500 px-6 py-10 text-center">
            <h2 class="text-2xl font-bold text-white" x-text="$t('howItWorks.ctaTitle')"></h2>
            <p class="mt-2 text-sm text-white/80" x-text="$t('howItWorks.ctaText')"></p>
            <a href="{{ url('/leiloes') }}"
                class="mt-6 inline-flex h-11 items-center gap-2 rounded-lg bg-white px-6 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                <x-icon name="gavel" :size="16" />
                <span x-text="$t('howItWorks.ctaButton')"></span>
            </a>
        </section>
    </div>
</x-layout.public>
