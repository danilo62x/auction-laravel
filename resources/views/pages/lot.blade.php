<x-layout.public :pageTitle="$pageTitle ?? null">
    <div x-data="lotPage(@js($slug))">
        <template x-if="!lot">
            <div class="flex min-h-[70vh] w-full flex-col items-center justify-center px-4 py-16 text-center">
                <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="gavel" :size="36" />
                </span>
                <p class="mt-6 text-title-md font-bold text-heading">404</p>
                <h1 class="mt-1 text-xl font-semibold text-heading" x-text="$t('notFound.title')"></h1>
                <p class="mt-3 max-w-md text-sm text-muted" x-text="$t('notFound.text')"></p>
                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ url('/') }}"
                        class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="home" :size="16" />
                        <span x-text="$t('notFound.home')"></span>
                    </a>
                    <a href="{{ url('/leiloes') }}"
                        class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-5 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                        x-text="$t('notFound.auctions')"></a>
                </div>
            </div>
        </template>

        <template x-if="lot">
            <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <nav aria-label="Breadcrumb">
                    <ol class="flex flex-wrap items-center gap-1.5 text-sm">
                        <li class="flex min-w-0 items-center gap-1.5">
                            <a href="{{ url('/') }}" class="truncate text-muted transition hover:text-brand-600 dark:hover:text-brand-400"
                                x-text="$t('nav.home')"></a>
                            <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                        </li>
                        <li class="flex min-w-0 items-center gap-1.5">
                            <a :href="auction ? `{{ url('/leilao') }}/${auction.slug}` : '{{ url('/leiloes') }}'"
                                class="truncate text-muted transition hover:text-brand-600 dark:hover:text-brand-400"
                                x-text="auction ? auction.title : $t('nav.auctions')"></a>
                            <x-icon name="chevron-right" :size="14" class="text-gray-400" />
                        </li>
                        <li class="flex min-w-0 items-center gap-1.5">
                            <span aria-current="page" class="truncate font-medium text-heading"
                                x-text="$t('lot.number', { number: lot.number })"></span>
                        </li>
                    </ol>
                </nav>

                <div class="mt-6 grid gap-8 lg:grid-cols-[1fr_380px]">
                    {{-- ---- Conteúdo do lote ---- --}}
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-3">
                            <x-au.lot-status-pill status="lot.status" />
                            <template x-if="category">
                                <a :href="`{{ url('/leiloes') }}?categoria=${category.slug}`"
                                    class="inline-flex items-center gap-1.5 rounded-full border border-themed px-3 py-1 text-xs font-medium text-body transition hover:border-brand-300 hover:text-brand-600">
                                    <x-ui.icon-dyn expr="category.icon" :names="['truck', 'home', 'wrench', 'cpu', 'palette', 'gem']" :size="12" />
                                    <span x-text="category.name"></span>
                                </a>
                            </template>
                            <span class="text-xs text-muted" x-text="$t('lot.number', { number: lot.number })"></span>
                        </div>

                        <h1 class="mt-3 text-2xl font-bold text-heading sm:text-title-sm" x-text="lot.title"></h1>

                        <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-1 text-xs text-muted">
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="eye" :size="14" />
                                <span x-text="$t('common.viewsCount', { count: lot.views })"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="bookmark" :size="14" />
                                <span x-text="$t('common.watchersCount', { count: lot.watchers })"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="users" :size="14" />
                                <span x-text="$t('common.biddersCount', { count: $q.bidderCount($store.auction.bids, lot.id) })"></span>
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="clock" :size="14" />
                                <span x-text="$datetime(lot.closesAt)"></span>
                            </span>
                        </div>

                        <div class="mt-6">
                            <x-au.lot-gallery seeds="lot.seeds" alt="lot.title" />
                        </div>

                        <section class="surface-card mt-6 rounded-2xl border p-5">
                            <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                <x-icon name="file-text" :size="16" />
                                <span x-text="$t('lot.description')"></span>
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-body" x-text="lot.description"></p>
                        </section>

                        <section class="surface-card mt-5 rounded-2xl border p-5">
                            <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                <x-icon name="shield-check" :size="16" />
                                <span x-text="$t('lot.report')"></span>
                            </h2>
                            <p class="mt-3 text-sm leading-relaxed text-body" x-text="lot.report"></p>
                        </section>

                        <section class="surface-card mt-5 rounded-2xl border p-5">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h2 class="flex items-center gap-2 text-base font-semibold text-heading">
                                    <x-icon name="gavel" :size="16" />
                                    <span x-text="$t('lot.history')"></span>
                                </h2>
                                <span class="text-xs text-muted" x-text="$t('common.bidsCount', { count: $q.bidCount($store.auction.bids, lot.id) })"></span>
                            </div>
                            <div class="mt-2">
                                <x-au.bid-history lotId="lot.id" />
                            </div>
                        </section>
                    </div>

                    {{-- ---- Caixa de lance ---- --}}
                    <div class="min-w-0 lg:sticky lg:top-24 lg:self-start">
                        <x-au.bid-box lot="lot" />

                        <template x-if="auction">
                            <div class="surface-card mt-5 rounded-2xl border p-5">
                                <p class="text-xs text-muted" x-text="$t('common.auction')"></p>
                                <a :href="`{{ url('/leilao') }}/${auction.slug}`"
                                    class="mt-1 block font-semibold text-heading transition hover:text-brand-600 dark:hover:text-brand-400"
                                    x-text="auction.title"></a>
                                <p class="mt-2 inline-flex items-center gap-1.5 text-xs text-muted">
                                    <x-icon name="map-pin" :size="13" />
                                    <span x-text="auction.location"></span>
                                </p>
                                <p class="mt-1 inline-flex items-center gap-1.5 text-xs text-muted">
                                    <x-icon name="eye" :size="13" />
                                    <span x-text="$number(lot.views)"></span>
                                </p>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- ---- Lotes parecidos ---- --}}
                <template x-if="similar.length > 0">
                    <section class="mt-12">
                        <h2 class="text-xl font-bold text-heading" x-text="$t('lot.similar')"></h2>
                        <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            <template x-for="item in similar" :key="item.id">
                                <div class="min-w-0"><x-au.lot-card lot="item" :showAuction="true" /></div>
                            </template>
                        </div>
                    </section>
                </template>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function lotPage(slug) {
                return {
                    slug,
                    get lot() {
                        return $q.lotBySlug($store.auction.lots, this.slug) || null;
                    },
                    get auction() {
                        return this.lot ? $q.auctionById($store.auction.auctions, this.lot.auctionId) : null;
                    },
                    get category() {
                        return this.lot ? $q.categoryById($store.auction.categories, this.lot.categoryId) : null;
                    },
                    get similar() {
                        return this.lot ? $q.similarLots($store.auction.lots, this.lot, 4) : [];
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
