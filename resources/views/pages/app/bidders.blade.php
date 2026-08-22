<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="biddersPage()">
        <x-app.page-header title="$t('bidders.title')" subtitle="$t('bidders.subtitle')" />

        <x-ui.filter-bar search="search" searchPlaceholder="$t('bidders.searchPlaceholder')">
            <x-ui.filter-select model="auctionId" label="$t('bidders.filterAuction')">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="a in $store.auction.auctions" :key="a.id">
                    <option :value="String(a.id)" x-text="a.title"></option>
                </template>
            </x-ui.filter-select>
            <label class="flex items-center gap-2 text-sm text-muted">
                <span class="whitespace-nowrap" x-text="$t('bidders.onlyBlocked')"></span>
                <x-ui.switch-toggle checked="onlyBlocked" change="onlyBlocked = !onlyBlocked" size="sm" />
            </label>
        </x-ui.filter-bar>

        <template x-if="rows.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[56rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs tracking-wider text-muted uppercase">
                                <th class="px-5 py-3 font-medium" x-text="$t('bidders.columns.bidder')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('bidders.columns.document')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('bidders.columns.joined')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('bidders.columns.limit')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('bidders.columns.auctions')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('bidders.columns.status')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="bidder in rows" :key="bidder.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <x-ui.avatar src="bidder.avatar" name="bidder.name" size="sm" />
                                            <div class="min-w-0 max-w-[16rem]">
                                                <p class="truncate font-medium text-heading" x-text="bidder.name"></p>
                                                <p class="truncate text-xs text-muted" x-text="bidder.email"></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-muted" x-text="bidder.document"></td>
                                    <td class="px-5 py-3 whitespace-nowrap text-muted" x-text="$date(bidder.joinedAt)"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-body"
                                        x-text="bidder.limit === null ? $t('bidders.noLimit') : $money(bidder.limit)"></td>
                                    <td class="px-5 py-3">
                                        <span class="inline-flex items-center gap-1.5 text-xs text-muted">
                                            <x-icon name="gavel" :size="13" />
                                            <span class="font-medium text-body" x-text="bidder.auctionIds.length"></span>
                                        </span>
                                    </td>
                                    <td class="px-5 py-3">
                                        <template x-if="bidder.blocked">
                                            <span class="contents">
                                                <x-ui.badge color="'error'" dot><span x-text="$t('bidders.blocked')"></span></x-ui.badge>
                                            </span>
                                        </template>
                                        <template x-if="!bidder.blocked">
                                            <span class="contents">
                                                <x-ui.badge color="'success'" dot><span x-text="$t('bidders.active')"></span></x-ui.badge>
                                            </span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-1">
                                            <button type="button" @click="openEnrollment(bidder)"
                                                :title="$t('bidders.enrollTitle')" :aria-label="$t('bidders.enrollTitle')"
                                                class="rounded-lg border border-themed p-2 text-muted transition hover:text-brand-600">
                                                <x-icon name="user-check" :size="15" />
                                            </button>
                                            <button type="button" @click="onToggleBlock(bidder)"
                                                :title="bidder.blocked ? $t('bidders.unblock') : $t('bidders.block')"
                                                :aria-label="bidder.blocked ? $t('bidders.unblock') : $t('bidders.block')"
                                                class="rounded-lg border border-themed p-2 transition"
                                                :class="bidder.blocked ? 'text-error-500' : 'text-muted hover:text-error-500'">
                                                <x-icon name="ban" :size="15" />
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
                <x-ui.empty-state icon="users" title="$t('bidders.empty')" description="$t('bidders.emptyDesc')">
                    <button type="button" @click="search = ''; auctionId = ''; onlyBlocked = false"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>

        <x-ui.modal open="current !== null" close="editingId = null" size="lg"
            title="current ? current.name : ''" subtitle="$t('bidders.enrollHint')">
            <template x-if="current">
                <div class="space-y-5">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('bidders.limitLabel')"></label>
                        <input type="number" min="0" step="1000" x-model="limitValue" :placeholder="$t('bidders.noLimit')"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium text-heading" x-text="$t('bidders.enrollTitle')"></p>
                        <ul class="divide-y divide-themed">
                            <template x-for="auction in $store.auction.auctions" :key="auction.id">
                                <li class="flex items-center justify-between gap-3 py-3">
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-medium text-heading" x-text="auction.title"></p>
                                        <p class="truncate text-xs text-muted"
                                            x-text="$t('status.auction.' + auction.status) + ' · ' + $date(auction.closesAt)"></p>
                                    </div>
                                    <x-ui.switch-toggle checked="current.auctionIds.includes(auction.id)"
                                        change="toggleEnrollment(auction.id)" size="sm" />
                                </li>
                            </template>
                        </ul>
                    </div>
                </div>
            </template>

            <x-slot:footer>
                <button type="button" @click="editingId = null"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.close')"></button>
                <button type="button" @click="saveLimit()"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function biddersPage() {
                return {
                    search: '',
                    auctionId: '',
                    onlyBlocked: false,
                    editingId: null,
                    limitValue: '',

                    get rows() {
                        const q = this.search.trim().toLowerCase();
                        return $store.auction.bidders.filter((b) => {
                            if (this.onlyBlocked && !b.blocked) return false;
                            if (this.auctionId && !b.auctionIds.includes(Number(this.auctionId))) return false;
                            if (!q) return true;
                            return b.name.toLowerCase().includes(q) || b.document.toLowerCase().includes(q);
                        });
                    },
                    get current() {
                        if (this.editingId === null) return null;
                        return $q.bidderById($store.auction.bidders, this.editingId) || null;
                    },
                    openEnrollment(bidder) {
                        this.editingId = bidder.id;
                        this.limitValue = bidder.limit === null ? '' : String(bidder.limit);
                    },
                    saveLimit() {
                        if (!this.current) return;
                        const raw = String(this.limitValue).trim();
                        $store.auction.saveBidder({ id: this.current.id, limit: raw === '' ? null : Number(raw) });
                        $store.ui.notifySuccess($t('bidders.limitSaved'));
                        this.editingId = null;
                    },
                    toggleEnrollment(auctionId) {
                        if (!this.current) return;
                        $store.auction.toggleEnrollment(this.current.id, auctionId);
                        $store.ui.notifySuccess($t('bidders.enrollUpdated'));
                    },
                    onToggleBlock(bidder) {
                        $store.auction.toggleBlocked(bidder.id);
                        if (bidder.blocked) $store.ui.notifySuccess($t('bidders.unblockedToast'));
                        else $store.ui.notify($t('bidders.blockedToast'), 'warning');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
