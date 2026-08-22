<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-5xl px-4 py-10 sm:px-6 lg:px-8" x-data="myBidsPage()">
        <header class="mb-6">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('myBids.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('myBids.subtitle')"></p>
            <p class="mt-2 text-xs text-muted" x-text="$t('myBids.summary', { count: rows.length })"></p>
        </header>

        <div class="mb-6 flex flex-wrap gap-2">
            <template x-for="item in groups" :key="item.value">
                <button type="button" @click="group = item.value"
                    class="inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium transition"
                    :class="group === item.value ? 'bg-brand-500 text-white' : 'surface-card border border-themed text-body hover:text-heading'">
                    <x-ui.icon-dyn expr="item.icon" :names="['trending-up', 'trending-down', 'award']" :size="15" />
                    <span x-text="$t('myBids.tabs.' + item.value)"></span>
                    <span class="rounded-full px-1.5 text-xs font-semibold"
                        :class="group === item.value ? 'bg-white/20' : 'bg-gray-100 dark:bg-gray-800'"
                        x-text="$q.myLotsByGroup(rows, item.value).length"></span>
                </button>
            </template>
        </div>

        <template x-if="visible.length > 0">
            <ul class="flex flex-col gap-4">
                <template x-for="row in visible" :key="row.lot.id">
                    <li class="surface-card rounded-2xl border p-4"
                        x-data="{
                            get auction() { return $q.auctionById($store.auction.auctions, row.lot.auctionId) },
                            get award() { return $q.awardOfLot($store.auction.awards, row.lot.id) },
                            get behind() { return Math.max(0, row.leading.amount + row.lot.increment - row.myBid.amount) },
                            get live() { return row.lot.status === 'aberto' && this.auction && this.auction.status === 'aberto' },
                            get accent() {
                                return ({ ganhando: 'text-success-600', coberto: 'text-warning-600', arrematado: 'text-brand-600 dark:text-brand-400' })[row.group];
                            },
                        }">
                        <div class="flex flex-col gap-4 sm:flex-row">
                            <a :href="`{{ url('/lote') }}/${row.lot.slug}`" class="shrink-0">
                                <img :src="$img(row.lot.seeds[0] || row.lot.slug, 240, 200)" :alt="row.lot.title" loading="lazy"
                                    class="h-24 w-full rounded-xl object-cover sm:w-36" />
                            </a>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs text-muted" x-text="auction ? auction.title : ''"></p>
                                <a :href="`{{ url('/lote') }}/${row.lot.slug}`"
                                    class="mt-0.5 block truncate font-semibold text-heading transition hover:text-brand-600 dark:hover:text-brand-400"
                                    x-text="row.lot.title"></a>

                                <div class="mt-3 grid gap-3 sm:grid-cols-3">
                                    <div class="min-w-0">
                                        <p class="text-xs text-muted" x-text="$t('myBids.yourBid')"></p>
                                        <p class="truncate text-sm font-semibold text-heading" x-text="$money(row.myBid.amount)"></p>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs text-muted" x-text="$t('myBids.leadingBid')"></p>
                                        <p class="truncate text-sm font-semibold" :class="accent" x-text="$money(row.leading.amount)"></p>
                                    </div>
                                    <div class="min-w-0">
                                        <template x-if="row.group === 'arrematado' && award">
                                            <div>
                                                <p class="text-xs text-muted" x-text="$t('myBids.totalDue')"></p>
                                                <p class="truncate text-sm font-semibold text-heading" x-text="$money(award.amount + award.commission)"></p>
                                            </div>
                                        </template>
                                        <template x-if="row.group === 'coberto'">
                                            <div>
                                                <p class="text-xs text-muted" x-text="$t('myBids.behind')"></p>
                                                <p class="truncate text-sm font-semibold text-warning-600" x-text="$money(behind)"></p>
                                            </div>
                                        </template>
                                        <template x-if="row.group === 'ganhando'">
                                            <div>
                                                <p class="text-xs text-muted" x-text="$t('common.status')"></p>
                                                <p class="truncate text-sm font-semibold text-success-600" x-text="$t('bid.winning')"></p>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <template x-if="row.group === 'arrematado' && award">
                                    <p class="mt-2 text-xs text-muted" x-text="$t('myBids.commission') + ': ' + $money(award.commission)"></p>
                                </template>
                            </div>

                            <div class="flex shrink-0 flex-row items-center justify-between gap-3 sm:flex-col sm:items-end sm:justify-center">
                                <template x-if="live">
                                    <span class="contents"><x-au.countdown target="row.lot.closesAt" size="sm" withIcon /></span>
                                </template>
                                <template x-if="!live">
                                    <span class="contents"><x-au.lot-status-pill status="row.lot.status" /></span>
                                </template>
                                <a :href="`{{ url('/lote') }}/${row.lot.slug}`"
                                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <span x-text="row.group === 'coberto' && live ? $t('myBids.coverIt') : $t('common.details')"></span>
                                    <x-icon name="arrow-right" :size="15" />
                                </a>
                            </div>
                        </div>
                    </li>
                </template>
            </ul>
        </template>

        <template x-if="visible.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="gavel" title="$t('myBids.empty')" description="$t('myBids.emptyDesc')">
                    <a href="{{ url('/leiloes') }}"
                        class="inline-flex h-11 items-center rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('myBids.emptyCta')"></a>
                </x-ui.empty-state>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function myBidsPage() {
                return {
                    group: 'ganhando',
                    groups: [
                        { value: 'ganhando', icon: 'trending-up' },
                        { value: 'coberto', icon: 'trending-down' },
                        { value: 'arrematado', icon: 'award' },
                    ],
                    get rows() {
                        return $q.myLots($store.auction.lots, $store.auction.bids, window.VISITOR_BIDDER_ID);
                    },
                    get visible() {
                        return $q.myLotsByGroup(this.rows, this.group);
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
