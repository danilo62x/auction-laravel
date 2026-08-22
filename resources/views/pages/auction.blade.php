<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="auctionPage(@js($slug))">
        {{-- Pregão inexistente cai no mesmo 404 do React. --}}
        <template x-if="!auction">
            <div class="flex min-h-[70vh] w-full flex-col items-center justify-center px-4 py-16 text-center">
                <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="gavel" :size="36" />
                </span>
                <p class="mt-6 text-title-md font-bold text-heading">404</p>
                <h1 class="mt-1 text-xl font-semibold text-heading" x-text="$t('notFound.title')"></h1>
                <p class="mt-3 max-w-md text-sm text-muted" x-text="$t('notFound.text')"></p>
                <a href="{{ url('/leiloes') }}"
                    class="mt-7 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('notFound.auctions')"></a>
            </div>
        </template>

        <template x-if="auction">
            <div>
                {{-- ---- Capa ---- --}}
                <section class="relative overflow-hidden border-b border-themed">
                    <div class="absolute inset-0">
                        <img :src="$img(auction.coverSeed, 1600, 700)" alt="" class="h-full w-full object-cover" />
                        <div class="absolute inset-0 bg-gray-900/80"></div>
                    </div>
                    <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                        <a href="{{ url('/leiloes') }}" class="inline-flex items-center gap-1.5 text-sm text-white/70 transition hover:text-white">
                            <x-icon name="chevron-left" :size="15" />
                            <span x-text="$t('nav.auctions')"></span>
                        </a>
                        <div class="mt-4 flex flex-wrap items-center gap-3">
                            <x-au.auction-status-pill status="auction.status" />
                            <template x-for="category in auctionCategories" :key="category.id">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 text-xs font-medium text-white/90 backdrop-blur">
                                    <x-ui.icon-dyn expr="category.icon" :names="['truck', 'home', 'wrench', 'cpu', 'palette', 'gem']" :size="12" />
                                    <span x-text="category.name"></span>
                                </span>
                            </template>
                        </div>
                        <h1 class="mt-4 max-w-3xl text-3xl font-bold text-white sm:text-title-md" x-text="auction.title"></h1>
                        <p class="mt-3 max-w-3xl text-base text-white/80" x-text="auction.description"></p>

                        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-3 text-sm text-white/75">
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="calendar" :size="15" />
                                <span x-text="$datetime(auction.opensAt)"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="clock" :size="15" />
                                <span x-text="$datetime(auction.closesAt)"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="percent" :size="15" />
                                <span x-text="$t('home.hero.commission', { percent: auction.commissionPercent })"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="map-pin" :size="15" />
                                <span x-text="auction.location"></span>
                            </span>
                            <template x-if="auction.status === 'aberto'">
                                <span class="inline-flex items-center gap-1.5 text-white">
                                    <x-icon name="timer" :size="15" />
                                    <x-au.countdown target="auction.closesAt" size="sm" />
                                </span>
                            </template>
                            <template x-if="auction.status === 'agendado'">
                                <span class="inline-flex items-center gap-1.5 text-white">
                                    <x-icon name="timer" :size="15" />
                                    <x-au.countdown target="auction.opensAt" size="sm" mode="opens" />
                                </span>
                            </template>
                        </div>
                    </div>
                </section>

                <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
                    <template x-if="auction.status === 'agendado'">
                        <p class="mb-6 rounded-xl bg-warning-50 px-4 py-3 text-sm text-warning-700 dark:bg-warning-500/15 dark:text-warning-500"
                            x-text="$t('auction.scheduled')"></p>
                    </template>
                    <template x-if="auction.status === 'encerrado'">
                        <p class="mb-6 rounded-xl bg-gray-100 px-4 py-3 text-sm text-body dark:bg-gray-800" x-text="$t('auction.finished')"></p>
                    </template>

                    <div class="grid gap-8 lg:grid-cols-[1fr_320px]">
                        {{-- ---- Lotes ---- --}}
                        <div class="min-w-0 lg:order-1">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h2 class="text-xl font-bold text-heading" x-text="$t('auction.lots')"></h2>
                                <div class="flex items-center gap-1 rounded-lg border border-themed p-1">
                                    <button type="button" @click="$store.ui.setLotView('grid')" :aria-label="$t('common.grid')"
                                        class="flex h-8 w-8 items-center justify-center rounded-md transition"
                                        :class="$store.ui.lotView === 'grid' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'">
                                        <x-icon name="grid" :size="16" />
                                    </button>
                                    <button type="button" @click="$store.ui.setLotView('list')" :aria-label="$t('common.list')"
                                        class="flex h-8 w-8 items-center justify-center rounded-md transition"
                                        :class="$store.ui.lotView === 'list' ? 'bg-brand-500 text-white' : 'text-muted hover:text-heading'">
                                        <x-icon name="list" :size="16" />
                                    </button>
                                </div>
                            </div>

                            <div class="mt-4">
                                <x-ui.filter-bar search="search" searchPlaceholder="$t('lotsAdmin.searchPlaceholder')">
                                    <x-ui.filter-select model="categoryId" label="$t('common.category')">
                                        <option value="" x-text="$t('common.all')"></option>
                                        <template x-for="category in auctionCategories" :key="category.id">
                                            <option :value="String(category.id)" x-text="category.name"></option>
                                        </template>
                                    </x-ui.filter-select>
                                    <x-ui.filter-select model="sort" label="$t('common.sortBy')">
                                        <template x-for="option in sorts" :key="option.value">
                                            <option :value="option.value" x-text="$t(option.key)"></option>
                                        </template>
                                    </x-ui.filter-select>
                                </x-ui.filter-bar>
                            </div>

                            <template x-if="visible.length > 0 && $store.ui.lotView === 'grid'">
                                <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                                    <template x-for="lot in visible" :key="lot.id">
                                        <div class="min-w-0"><x-au.lot-card lot="lot" /></div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="visible.length > 0 && $store.ui.lotView === 'list'">
                                <div class="flex flex-col gap-3">
                                    <template x-for="lot in visible" :key="lot.id">
                                        <div class="min-w-0"><x-au.lot-card lot="lot" view="list" /></div>
                                    </template>
                                </div>
                            </template>
                            <template x-if="visible.length === 0">
                                <div class="surface-card rounded-2xl border">
                                    <x-ui.empty-state icon="package" title="$t('auction.empty')" description="$t('auction.emptyDesc')">
                                        <button type="button" @click="search = ''; categoryId = ''"
                                            class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                                            x-text="$t('common.clearFilters')"></button>
                                    </x-ui.empty-state>
                                </div>
                            </template>
                        </div>

                        {{-- ---- Edital e condições ---- --}}
                        <aside class="min-w-0 space-y-6 lg:order-2">
                            <section class="surface-card rounded-2xl border p-5">
                                <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                    <x-icon name="user" :size="16" />
                                    <span x-text="$t('auctions.auctioneer')"></span>
                                </h2>
                                <div class="mt-4 flex items-center gap-3">
                                    <x-ui.avatar src="auctioneer ? auctioneer.avatar : null" name="auctioneer ? auctioneer.name : ''" size="md" />
                                    <div class="min-w-0">
                                        <p class="truncate font-medium text-heading" x-text="auctioneer ? auctioneer.name : '—'"></p>
                                        <p class="truncate text-xs text-muted"
                                            x-text="$t('auction.registration', { code: auctioneer ? auctioneer.registration : '—' })"></p>
                                    </div>
                                </div>
                                <p class="mt-3 inline-flex items-center gap-1.5 text-sm text-muted">
                                    <x-icon name="phone" :size="14" />
                                    <span x-text="auctioneer ? auctioneer.phone : '—'"></span>
                                </p>
                            </section>

                            <section class="surface-card rounded-2xl border p-5">
                                <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                    <x-icon name="file-text" :size="16" />
                                    <span x-text="$t('auction.notice')"></span>
                                </h2>
                                <ul class="mt-4 space-y-3 text-sm text-muted">
                                    <template x-for="(paragraph, i) in auction.notice" :key="i">
                                        <li class="flex gap-2">
                                            <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-500"></span>
                                            <span class="min-w-0" x-text="paragraph"></span>
                                        </li>
                                    </template>
                                </ul>
                            </section>

                            <section class="surface-card rounded-2xl border p-5">
                                <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                    <x-icon name="credit-card" :size="16" />
                                    <span x-text="$t('auction.payment')"></span>
                                </h2>
                                <ul class="mt-4 space-y-3 text-sm text-muted">
                                    <template x-for="(term, i) in auction.paymentTerms" :key="i">
                                        <li class="flex gap-2">
                                            <x-icon name="check" :size="15" class="mt-0.5 text-success-500" />
                                            <span class="min-w-0" x-text="term"></span>
                                        </li>
                                    </template>
                                </ul>
                            </section>
                        </aside>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function auctionPage(slug) {
                return {
                    slug,
                    search: '',
                    categoryId: '',
                    sort: 'closing',
                    sorts: [
                        { value: 'closing', key: 'auction.sort.closing' },
                        { value: 'number', key: 'auction.sort.number' },
                        { value: 'priceAsc', key: 'auction.sort.priceAsc' },
                        { value: 'priceDesc', key: 'auction.sort.priceDesc' },
                        { value: 'bids', key: 'auction.sort.bids' },
                    ],
                    sortValue: {
                        closing: 'closing',
                        number: 'number',
                        priceAsc: 'price-asc',
                        priceDesc: 'price-desc',
                        bids: 'bids',
                    },

                    get auction() {
                        return $q.auctionBySlug($store.auction.auctions, this.slug) || null;
                    },
                    get auctioneer() {
                        return this.auction
                            ? $q.auctioneerById($store.auction.auctioneers, this.auction.auctioneerId)
                            : null;
                    },
                    get auctionCategories() {
                        if (!this.auction) return [];
                        return this.auction.categoryIds
                            .map((id) => $q.categoryById($store.auction.categories, id))
                            .filter(Boolean);
                    },
                    get visible() {
                        if (!this.auction) return [];
                        let list = $q.lotsOfAuction($store.auction.lots, this.auction.id);
                        if (this.categoryId) list = list.filter((l) => String(l.categoryId) === this.categoryId);
                        list = $q.searchLots(list, this.search);
                        return $q.sortLots(list, $store.auction.bids, this.sortValue[this.sort] || 'closing');
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
