<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="dashboardPage()">
        <x-app.page-header title="$t('dashboard.title')" subtitle="$t('dashboard.subtitle')" />

        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-au.kpi-card title="$t('dashboard.kpi.openLots')" value="$number(openLots)"
                hint="$t('dashboard.kpi.openLotsHint')" icon="package" accent="brand" />
            <x-au.kpi-card title="$t('dashboard.kpi.bidsToday')" value="$number(bidsToday)"
                hint="$t('dashboard.kpi.bidsTodayHint')" icon="gavel" accent="info" />
            <x-au.kpi-card title="$t('dashboard.kpi.inDispute')" value="$moneyCompact(inDispute)"
                hint="$t('dashboard.kpi.inDisputeHint')" icon="dollar" accent="success" />
            <x-au.kpi-card title="$t('dashboard.kpi.sellRate')" value="$percent(sellRate)"
                hint="$t('dashboard.kpi.sellRateHint')" icon="trending-up" accent="warning" />
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-3">
            {{-- ---- Lances por dia ---- --}}
            <section class="surface-card min-w-0 rounded-2xl border p-5 xl:col-span-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.chart.title')"></h2>
                    <p class="text-xs text-muted" x-text="$t('dashboard.chart.hint', { count: days })"></p>
                </div>
                <div class="mt-4 min-w-0" x-ref="chart"></div>
            </section>

            {{-- ---- Lotes mais disputados ---- --}}
            <section class="surface-card min-w-0 rounded-2xl border p-5">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.hottest')"></h2>
                <template x-if="hottest.length > 0">
                    <ul class="mt-4 space-y-4">
                        <template x-for="lot in hottest" :key="lot.id">
                            <li class="min-w-0">
                                <div class="flex items-center justify-between gap-3">
                                    <a :href="`{{ url('/app/lotes') }}/${lot.id}`"
                                        class="min-w-0 truncate text-sm font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400"
                                        x-text="lot.title"></a>
                                    <span class="shrink-0 text-xs font-semibold text-muted"
                                        x-text="$q.bidCount($store.auction.bids, lot.id)"></span>
                                </div>
                                <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                    <span class="block h-full rounded-full bg-brand-500"
                                        :style="`width: ${($q.bidCount($store.auction.bids, lot.id) / maxBids) * 100}%`"></span>
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="hottest.length === 0">
                    <div>
                        <x-ui.empty-state icon="gavel" title="$t('dashboard.recent.empty')" description="$t('dashboard.recent.emptyDesc')" />
                    </div>
                </template>
            </section>
        </div>

        <div class="mt-6 grid gap-6 xl:grid-cols-2">
            {{-- ---- Encerrando primeiro ---- --}}
            <section class="surface-card min-w-0 rounded-2xl border p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.closing.title')"></h2>
                    <a href="{{ url('/app/lotes') }}" class="text-xs font-medium text-brand-500 hover:text-brand-600"
                        x-text="$t('common.viewAll')"></a>
                </div>

                <template x-if="closing.length > 0">
                    <ul class="mt-4 divide-y divide-themed">
                        <template x-for="lot in closing" :key="lot.id">
                            <li class="flex items-center gap-3 py-3">
                                <img :src="$img(lot.seeds[0] || lot.slug, 120, 120)" alt="" loading="lazy"
                                    class="h-11 w-11 shrink-0 rounded-lg object-cover" />
                                <div class="min-w-0 flex-1">
                                    <a :href="`{{ url('/app/lotes') }}/${lot.id}`"
                                        class="block truncate text-sm font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400"
                                        x-text="lot.title"></a>
                                    <p class="truncate text-xs text-muted"
                                        x-text="$money($q.currentPrice(lot, $store.auction.bids)) + ' · ' + $t('common.bidsCount', { count: $q.bidCount($store.auction.bids, lot.id) })"></p>
                                </div>
                                <x-au.countdown target="lot.closesAt" size="sm" class="shrink-0" />
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="closing.length === 0">
                    <div>
                        <x-ui.empty-state icon="timer" title="$t('dashboard.closing.empty')" description="$t('dashboard.closing.emptyDesc')" />
                    </div>
                </template>
            </section>

            {{-- ---- Lances recentes ---- --}}
            <section class="surface-card min-w-0 rounded-2xl border p-5">
                <h2 class="text-base font-semibold text-heading" x-text="$t('dashboard.recent.title')"></h2>

                <template x-if="recent.length > 0">
                    <ul class="mt-4 divide-y divide-themed">
                        <template x-for="bid in recent" :key="bid.id">
                            <li class="flex items-center gap-3 py-3">
                                <x-ui.avatar src="bidderOf(bid) ? bidderOf(bid).avatar : null" name="bidderOf(bid) ? bidderOf(bid).name : ''" size="sm" />
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-medium text-heading" x-text="bidderOf(bid) ? bidderOf(bid).name : '—'"></p>
                                    <p class="truncate text-xs text-muted" x-text="lotOf(bid) ? lotOf(bid).title : '—'"></p>
                                </div>
                                <div class="shrink-0 text-right">
                                    <p class="text-sm font-semibold text-heading" x-text="$money(bid.amount)"></p>
                                    <p class="flex items-center justify-end gap-1 text-xs text-muted">
                                        <template x-if="bid.auto">
                                            <span class="inline-flex items-center"><x-icon name="zap" :size="11" /></span>
                                        </template>
                                        <span x-text="$datetime(bid.at)"></span>
                                    </p>
                                </div>
                            </li>
                        </template>
                    </ul>
                </template>
                <template x-if="recent.length === 0">
                    <div>
                        <x-ui.empty-state icon="gavel" title="$t('dashboard.recent.empty')" description="$t('dashboard.recent.emptyDesc')" />
                    </div>
                </template>
            </section>
        </div>
    </div>

    @push('scripts')
        <script>
            function dashboardPage() {
                return {
                    days: 14,
                    chart: null,

                    get now() {
                        return $store.clock.now;
                    },
                    get openLots() {
                        return $q.liveLots($store.auction.lots, $store.auction.auctions).length;
                    },
                    get bidsToday() {
                        return $q.bidsToday($store.auction.bids, this.now);
                    },
                    get inDispute() {
                        return $q.valueInDispute($store.auction.lots, $store.auction.auctions, $store.auction.bids);
                    },
                    get sellRate() {
                        return $q.sellThroughRate($store.auction.lots);
                    },
                    get series() {
                        return $q.bidsByDay($store.auction.bids, this.days, this.now);
                    },
                    get closing() {
                        return $q.closingSoon($store.auction.lots, $store.auction.auctions, 5, this.now);
                    },
                    get recent() {
                        return $q.recentBids($store.auction.bids, 6);
                    },
                    get hottest() {
                        return $q.hottestLots($q.liveLots($store.auction.lots, $store.auction.auctions), $store.auction.bids, 5);
                    },
                    get maxBids() {
                        return Math.max(1, ...this.hottest.map((l) => $q.bidCount($store.auction.bids, l.id)));
                    },
                    bidderOf(bid) {
                        return $q.bidderById($store.auction.bidders, bid.bidderId);
                    },
                    lotOf(bid) {
                        return $q.lotById($store.auction.lots, bid.lotId);
                    },

                    chartOptions() {
                        const dark = $store.ui.darkMode;
                        const fg = dark ? '#98a2b3' : '#667085';
                        const grid = dark ? '#1f2937' : '#e4e7ec';
                        const series = this.series;
                        return {
                            chart: { type: 'area', height: 280, fontFamily: 'Outfit, sans-serif', foreColor: fg, toolbar: { show: false }, zoom: { enabled: false } },
                            colors: ['#465fff'],
                            grid: { borderColor: grid, strokeDashArray: 4 },
                            tooltip: { theme: dark ? 'dark' : 'light' },
                            legend: { labels: { colors: fg } },
                            dataLabels: { enabled: false },
                            stroke: { curve: 'smooth', width: 2 },
                            fill: { type: 'gradient', gradient: { opacityFrom: 0.35, opacityTo: 0.05 } },
                            xaxis: {
                                categories: series.map((p) => auFormat.dayMonth(p.label)),
                                labels: { rotate: 0, hideOverlappingLabels: true },
                                tickAmount: 6,
                                tooltip: { enabled: false },
                            },
                            yaxis: { labels: { formatter: (v) => String(Math.round(v)) } },
                            series: [{ name: $t('dashboard.chart.series'), data: series.map((p) => p.value) }],
                        };
                    },
                    init() {
                        this.$nextTick(() => this.render());
                        // Refaz o gráfico quando mudam os lances, o tema ou o idioma.
                        Alpine.effect(() => {
                            $store.auction.bids.length;
                            $store.ui.darkMode;
                            $store.ui.lang;
                            this.$nextTick(() => this.render());
                        });
                    },
                    render() {
                        const el = this.$refs.chart;
                        if (!el) return;
                        if (this.chart) {
                            this.chart.destroy();
                            this.chart = null;
                        }
                        this.chart = new ApexCharts(el, this.chartOptions());
                        this.chart.render();
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
