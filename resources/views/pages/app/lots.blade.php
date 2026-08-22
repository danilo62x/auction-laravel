<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="lotsAdminPage()">
        <x-app.page-header title="$t('lotsAdmin.title')" subtitle="$t('lotsAdmin.subtitle')">
            <x-slot:action>
                <button type="button" @click="createLot()"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" />
                    <span x-text="$t('lotsAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('lotsAdmin.searchPlaceholder')">
            <x-ui.filter-select model="auctionId" label="$t('common.auction')">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="a in $store.auction.auctions" :key="a.id">
                    <option :value="String(a.id)" x-text="a.title"></option>
                </template>
            </x-ui.filter-select>
            <x-ui.filter-select model="categoryId" label="$t('common.category')">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="c in $store.auction.categories" :key="c.id">
                    <option :value="String(c.id)" x-text="c.name"></option>
                </template>
            </x-ui.filter-select>
            <x-ui.filter-select model="status" label="$t('common.status')">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="s in statuses" :key="s.value">
                    <option :value="s.value" x-text="$t('status.lot.' + s.key)"></option>
                </template>
            </x-ui.filter-select>
        </x-ui.filter-bar>

        <template x-if="rows.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[64rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs tracking-wider text-muted uppercase">
                                <th class="px-5 py-3 font-medium" x-text="$t('lotsAdmin.columns.lot')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('lotsAdmin.columns.auction')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('lotsAdmin.columns.start')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('lotsAdmin.columns.increment')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('lotsAdmin.columns.reserve')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('lotsAdmin.columns.current')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('lotsAdmin.columns.bids')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('lotsAdmin.columns.closes')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('lotsAdmin.columns.status')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="lot in rows" :key="lot.id">
                                <tr class="border-b border-themed last:border-0"
                                    x-data="{
                                        get auction() { return $q.auctionById($store.auction.auctions, lot.auctionId) },
                                        get category() { return $q.categoryById($store.auction.categories, lot.categoryId) },
                                        get live() { return lot.status === 'aberto' && this.auction && this.auction.status === 'aberto' },
                                    }">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <img :src="$img(lot.seeds[0] || lot.slug, 96, 96)" alt="" loading="lazy"
                                                class="h-10 w-10 shrink-0 rounded-lg object-cover" />
                                            <div class="min-w-0 max-w-[18rem]">
                                                <a :href="`{{ url('/app/lotes') }}/${lot.id}`"
                                                    class="block truncate font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400"
                                                    x-text="lot.number + '. ' + lot.title"></a>
                                                <span class="block truncate text-xs text-muted" x-text="category ? category.name : '—'"></span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="max-w-[14rem] truncate px-5 py-3 text-muted" x-text="auction ? auction.title : '—'"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-muted" x-text="$money(lot.startPrice)"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-muted" x-text="$money(lot.increment)"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-muted"
                                        x-text="lot.reservePrice === null ? '—' : $money(lot.reservePrice)"></td>
                                    <td class="px-5 py-3 text-right font-semibold whitespace-nowrap text-heading"
                                        x-text="$money($q.currentPrice(lot, $store.auction.bids))"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-body"
                                        x-text="$q.bidCount($store.auction.bids, lot.id)"></td>
                                    <td class="px-5 py-3 whitespace-nowrap text-muted">
                                        <template x-if="live">
                                            <span class="contents"><x-au.countdown target="lot.closesAt" size="sm" /></span>
                                        </template>
                                        <template x-if="!live">
                                            <span x-text="$datetime(lot.closesAt)"></span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3"><x-au.lot-status-pill status="lot.status" /></td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-1">
                                            <template x-if="live">
                                                <button type="button" @click="closeLot(lot)" :title="$t('lotsAdmin.closeNow')" :aria-label="$t('lotsAdmin.closeNow')"
                                                    class="rounded-lg border border-themed p-2 text-muted transition hover:text-warning-600">
                                                    <x-icon name="flag" :size="15" />
                                                </button>
                                            </template>
                                            <a :href="`{{ url('/app/lotes') }}/${lot.id}`" :title="$t('common.edit')" :aria-label="$t('common.edit')"
                                                class="rounded-lg border border-themed p-2 text-muted transition hover:text-brand-600">
                                                <x-icon name="edit" :size="15" />
                                            </a>
                                            <button type="button" @click="remove(lot)" :title="$t('common.remove')" :aria-label="$t('common.remove')"
                                                class="rounded-lg border border-themed p-2 text-muted transition hover:border-error-300 hover:text-error-500">
                                                <x-icon name="trash" :size="15" />
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <template x-if="rows.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="package" title="$t('lotsAdmin.empty')" description="$t('lotsAdmin.emptyDesc')">
                    <button type="button" @click="clearFilters()"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function lotsAdminPage() {
                return {
                    search: '',
                    auctionId: '',
                    categoryId: '',
                    status: '',
                    statuses: [
                        { value: 'aberto', key: 'aberto' },
                        { value: 'arrematado', key: 'arrematado' },
                        { value: 'sem-lance', key: 'semLance' },
                        { value: 'retirado', key: 'retirado' },
                    ],

                    get rows() {
                        let list = [...$store.auction.lots];
                        if (this.auctionId) list = list.filter((l) => String(l.auctionId) === this.auctionId);
                        if (this.categoryId) list = list.filter((l) => String(l.categoryId) === this.categoryId);
                        if (this.status) list = list.filter((l) => l.status === this.status);
                        list = $q.searchLots(list, this.search);
                        return list.sort((a, b) => a.auctionId - b.auctionId || a.number - b.number);
                    },
                    createLot() {
                        const target = this.auctionId ? Number(this.auctionId) : $store.auction.auctions[0]?.id;
                        const lot = $store.auction.saveLot({ auctionId: target, title: $t('lotsAdmin.new') });
                        $store.ui.notifySuccess($t('lotsAdmin.created'));
                        window.location.href = '{{ url('/app/lotes') }}/' + lot.id;
                    },
                    remove(lot) {
                        if (!window.confirm($t('lotsAdmin.confirmRemove', { title: lot.title }))) return;
                        $store.auction.removeLot(lot.id);
                        $store.ui.notify($t('lotsAdmin.removed'), 'warning');
                    },
                    closeLot(lot) {
                        $store.auction.closeLot(lot.id);
                        $store.ui.notifySuccess($t('lotsAdmin.closed'));
                    },
                    clearFilters() {
                        this.search = '';
                        this.auctionId = '';
                        this.categoryId = '';
                        this.status = '';
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
