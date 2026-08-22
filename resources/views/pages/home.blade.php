<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="homePage()">
        {{-- ---- Pregão em destaque ---- --}}
        <template x-if="featured">
            <section class="relative overflow-hidden border-b border-themed">
                {{-- Sobreposição em `absolute inset-0` e conteúdo em `relative`:
                     com `-z-10` a imagem sai atrás do fundo do body e some. --}}
                <div class="absolute inset-0">
                    <img :src="$img(featured.coverSeed, 1600, 900)" alt="" class="h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gray-900/80 backdrop-blur-sm"></div>
                </div>

                <div class="relative mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
                    <div class="grid items-center gap-10 lg:grid-cols-[1.15fr_1fr]">
                        <div class="min-w-0">
                            <p class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/90 backdrop-blur">
                                <x-icon name="gavel" :size="13" />
                                <span x-text="$t('home.hero.eyebrow')"></span>
                            </p>
                            <h1 class="mt-5 text-3xl font-bold text-white sm:text-title-md lg:text-title-lg" x-text="featured.title"></h1>
                            <p class="mt-4 max-w-2xl text-base text-white/80" x-text="featured.description"></p>

                            <div class="mt-6 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-white/70">
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="package" :size="15" />
                                    <span x-text="$t('home.hero.openLots', { count: featuredLots.length })"></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="percent" :size="15" />
                                    <span x-text="$t('home.hero.commission', { percent: featured.commissionPercent })"></span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <x-icon name="map-pin" :size="15" />
                                    <span x-text="featured.location"></span>
                                </span>
                            </div>

                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a :href="`{{ url('/leilao') }}/${featured.slug}`"
                                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="gavel" :size="16" />
                                    <span x-text="$t('home.hero.cta')"></span>
                                </a>
                                <a href="{{ url('/como-funciona') }}"
                                    class="inline-flex h-11 items-center gap-2 rounded-lg border border-white/30 px-5 text-sm font-medium text-white transition hover:bg-white/10"
                                    x-text="$t('home.hero.secondary')"></a>
                            </div>
                        </div>

                        <div class="min-w-0 rounded-2xl border border-white/15 bg-white/10 p-6 backdrop-blur">
                            <p class="text-xs tracking-wider text-white/60 uppercase" x-text="$t('countdown.endsIn')"></p>
                            <div class="mt-2 text-white">
                                <x-au.countdown target="featured.closesAt" size="lg" />
                            </div>
                            <dl class="mt-6 space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-3 border-t border-white/15 pt-3">
                                    <dt class="text-white/60" x-text="$t('auctions.opensAt')"></dt>
                                    <dd class="font-medium text-white" x-text="$date(featured.opensAt)"></dd>
                                </div>
                                <div class="flex items-center justify-between gap-3 border-t border-white/15 pt-3">
                                    <dt class="text-white/60" x-text="$t('auctions.closesAt')"></dt>
                                    <dd class="font-medium text-white" x-text="$date(featured.closesAt)"></dd>
                                </div>
                                <div class="flex items-center justify-between gap-3 border-t border-white/15 pt-3">
                                    <dt class="text-white/60" x-text="$t('auctions.auctioneer')"></dt>
                                    <dd class="truncate font-medium text-white" x-text="auctioneer ? auctioneer.name : '—'"></dd>
                                </div>
                            </dl>
                            <p class="mt-4 text-xs text-white/60"
                                x-text="$t('home.hero.byAuctioneer', { name: auctioneer ? auctioneer.name : '—' })"></p>
                        </div>
                    </div>
                </div>
            </section>
        </template>

        {{-- ---- Encerrando primeiro ---- --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div class="min-w-0">
                    <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.closing.title')"></h2>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.closing.subtitle')"></p>
                </div>
                <a href="{{ url('/leiloes') }}" class="inline-flex items-center gap-1 text-sm font-medium text-brand-500 hover:text-brand-600">
                    <span x-text="$t('common.viewAll')"></span>
                    <x-icon name="arrow-right" :size="15" />
                </a>
            </div>

            <template x-if="closing.length > 0">
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="lot in closing" :key="lot.id">
                        <div class="min-w-0"><x-au.lot-card lot="lot" :showAuction="true" /></div>
                    </template>
                </div>
            </template>
            <template x-if="closing.length === 0">
                <div class="surface-card mt-6 rounded-2xl border">
                    <x-ui.empty-state icon="timer" title="$t('home.closing.empty')" description="$t('home.closing.emptyDesc')" />
                </div>
            </template>
        </section>

        {{-- ---- Categorias ---- --}}
        <section class="border-y border-themed bg-gray-50 py-14 dark:bg-gray-900/40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.categories.title')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('home.categories.subtitle')"></p>
                <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <template x-for="category in $store.auction.categories" :key="category.id">
                        <div class="min-w-0">
                            <x-au.category-card category="category" count="$q.lotsOfCategory($store.auction.lots, category.id).length" />
                        </div>
                    </template>
                </div>
            </div>
        </section>

        {{-- ---- Como funciona ---- --}}
        <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-[1fr_1.4fr]">
                <div class="min-w-0">
                    <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.how.title')"></h2>
                    <p class="mt-1 text-sm text-muted" x-text="$t('home.how.subtitle')"></p>
                    <a href="{{ url('/como-funciona') }}"
                        class="mt-5 inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                        <span x-text="$t('home.how.cta')"></span>
                        <x-icon name="arrow-right" :size="15" />
                    </a>
                </div>

                <ol class="grid gap-4 sm:grid-cols-3">
                    @foreach ([['s1', 'user-check'], ['s3', 'gavel'], ['s4', 'timer']] as $step)
                        <li class="surface-card min-w-0 rounded-2xl border p-5">
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-icon :name="$step[1]" :size="20" />
                            </span>
                            <h3 class="mt-4 font-semibold text-heading" x-text="$t('howItWorks.steps.{{ $step[0] }}.title')"></h3>
                            <p class="mt-1.5 text-sm text-muted" x-text="$t('howItWorks.steps.{{ $step[0] }}.text')"></p>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- ---- Últimos arremates ---- --}}
        <section class="border-t border-themed bg-gray-50 py-14 dark:bg-gray-900/40">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <h2 class="text-title-sm font-bold text-heading" x-text="$t('home.awards.title')"></h2>
                <p class="mt-1 text-sm text-muted" x-text="$t('home.awards.subtitle')"></p>

                <template x-if="recentAwards.length > 0">
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        <template x-for="row in recentAwards" :key="row.lot.id">
                            <a :href="`{{ url('/lote') }}/${row.lot.slug}`"
                                class="surface-card group flex min-w-0 gap-4 rounded-2xl border p-4 transition hover:shadow-theme-md">
                                <img :src="$img(row.lot.seeds[0] || row.lot.slug, 160, 160)" :alt="row.lot.title" loading="lazy"
                                    class="h-16 w-16 shrink-0 rounded-xl object-cover" />
                                <div class="min-w-0 flex-1">
                                    <h3 class="line-clamp-2 text-sm font-semibold text-heading transition group-hover:text-brand-600 dark:group-hover:text-brand-400"
                                        x-text="row.lot.title"></h3>
                                    <p class="mt-1 truncate text-sm font-bold text-brand-600 dark:text-brand-400" x-text="$money(row.total)"></p>
                                    <p class="truncate text-xs text-muted"
                                        x-text="$t('common.bidsCount', { count: $q.bidderCount($store.auction.bids, row.lot.id) }) + ' · ' + $date(row.award.at)"></p>
                                </div>
                            </a>
                        </template>
                    </div>
                </template>
                <template x-if="recentAwards.length === 0">
                    <div class="surface-card mt-6 rounded-2xl border">
                        <x-ui.empty-state icon="award" title="$t('home.awards.empty')" />
                    </div>
                </template>

                {{-- ---- Números ---- --}}
                <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <template x-for="stat in stats" :key="stat.key">
                        <div class="surface-card flex min-w-0 items-center gap-4 rounded-2xl border p-5">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                                <x-ui.icon-dyn expr="stat.icon" :names="['package', 'users', 'trending-up', 'dollar']" :size="20" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-xl font-bold text-heading" x-text="stat.value"></p>
                                <p class="truncate text-xs text-muted" x-text="stat.label"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </section>
    </div>

    @push('scripts')
        <script>
            function homePage() {
                return {
                    get now() {
                        return $store.clock.now;
                    },
                    get featured() {
                        return $q.featuredAuction($store.auction.auctions) || null;
                    },
                    get featuredLots() {
                        if (!this.featured) return [];
                        return $q.lotsOfAuction($store.auction.lots, this.featured.id).filter((l) => l.status === 'aberto');
                    },
                    get auctioneer() {
                        return this.featured
                            ? $q.auctioneerById($store.auction.auctioneers, this.featured.auctioneerId)
                            : null;
                    },
                    get closing() {
                        return $q.closingSoon($store.auction.lots, $store.auction.auctions, 8, this.now);
                    },
                    get recentAwards() {
                        return $q.latestAwards(
                            $store.auction.awards,
                            $store.auction.lots,
                            $store.auction.auctions,
                            $store.auction.bidders,
                            4
                        );
                    },
                    get stats() {
                        const lots = $store.auction.lots;
                        const auctions = $store.auction.auctions;
                        const bids = $store.auction.bids;
                        return [
                            { key: 'lots', icon: 'package', label: $t('home.stats.lots'), value: $number(lots.length) },
                            { key: 'bidders', icon: 'users', label: $t('home.stats.bidders'), value: $number($store.auction.bidders.length) },
                            { key: 'sold', icon: 'trending-up', label: $t('home.stats.sold'), value: $percent($q.sellThroughRate(lots)) },
                            { key: 'volume', icon: 'dollar', label: $t('home.stats.volume'), value: $moneyCompact($q.valueInDispute(lots, auctions, bids)) },
                        ];
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
