<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="awardsPage()">
        <x-app.page-header title="$t('awards.title')" subtitle="$t('awards.subtitle')" />

        <div class="mb-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-au.kpi-card title="$t('awards.kpi.sold')" value="$number(all.length)" icon="award" accent="brand" />
            <x-au.kpi-card title="$t('awards.kpi.revenue')" value="$moneyCompact(revenue)" icon="dollar" accent="success" />
            <x-au.kpi-card title="$t('awards.kpi.commission')" value="$moneyCompact(commission)" icon="percent" accent="info" />
            <x-au.kpi-card title="$t('awards.kpi.pending')" value="$moneyCompact(pending)" icon="wallet" accent="warning" />
        </div>

        <x-ui.filter-bar search="search" searchPlaceholder="$t('common.search')">
            <x-ui.filter-select model="payment" label="$t('awards.filterPayment')">
                <option value="" x-text="$t('common.all')"></option>
                <template x-for="p in payments" :key="p">
                    <option :value="p" x-text="$t('status.payment.' + p)"></option>
                </template>
            </x-ui.filter-select>
        </x-ui.filter-bar>

        <template x-if="rows.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[58rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs tracking-wider text-muted uppercase">
                                <th class="px-5 py-3 font-medium" x-text="$t('awards.columns.lot')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('awards.columns.buyer')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('awards.columns.amount')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('awards.columns.commission')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('awards.columns.total')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('awards.columns.date')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('awards.columns.payment')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="row in rows" :key="row.lot.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="max-w-[20rem] px-5 py-3">
                                        <a :href="`{{ url('/app/lotes') }}/${row.lot.id}`"
                                            class="block truncate font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400"
                                            x-text="row.lot.title"></a>
                                        <span class="block truncate text-xs text-muted" x-text="row.auction.title"></span>
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-2">
                                            <x-ui.avatar src="row.bidder ? row.bidder.avatar : null" name="row.bidder ? row.bidder.name : ''" size="xs" />
                                            <span class="min-w-0 max-w-[11rem] truncate text-body" x-text="row.bidder ? row.bidder.name : '—'"></span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-body" x-text="$money(row.award.amount)"></td>
                                    <td class="px-5 py-3 text-right whitespace-nowrap text-muted" x-text="$money(row.award.commission)"></td>
                                    <td class="px-5 py-3 text-right font-semibold whitespace-nowrap text-heading" x-text="$money(row.total)"></td>
                                    <td class="px-5 py-3 whitespace-nowrap text-muted">
                                        <span x-text="$date(row.award.at)"></span>
                                        <template x-if="row.award.paidAt">
                                            <span class="block text-xs" x-text="$t('awards.paidAt', { date: $date(row.award.paidAt) })"></span>
                                        </template>
                                    </td>
                                    <td class="px-5 py-3"><x-au.payment-pill status="row.award.payment" /></td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-1">
                                            <template x-if="row.award.payment !== 'pago'">
                                                <button type="button" @click="updatePayment(row.lot.id, 'pago')"
                                                    :title="$t('awards.markPaid')" :aria-label="$t('awards.markPaid')"
                                                    class="rounded-lg border border-themed p-2 text-muted transition hover:text-success-600">
                                                    <x-icon name="check-circle" :size="15" />
                                                </button>
                                            </template>
                                            <template x-if="row.award.payment !== 'atrasado'">
                                                <button type="button" @click="updatePayment(row.lot.id, 'atrasado')"
                                                    :title="$t('awards.markLate')" :aria-label="$t('awards.markLate')"
                                                    class="rounded-lg border border-themed p-2 text-muted transition hover:text-error-500">
                                                    <x-icon name="alert-triangle" :size="15" />
                                                </button>
                                            </template>
                                            <template x-if="row.award.payment !== 'pendente'">
                                                <button type="button" @click="updatePayment(row.lot.id, 'pendente')"
                                                    :title="$t('awards.markPending')" :aria-label="$t('awards.markPending')"
                                                    class="rounded-lg border border-themed p-2 text-muted transition hover:text-warning-600">
                                                    <x-icon name="clock" :size="15" />
                                                </button>
                                            </template>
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
                <x-ui.empty-state icon="award" title="$t('awards.empty')" description="$t('awards.emptyDesc')">
                    <button type="button" @click="search = ''; payment = ''"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function awardsPage() {
                return {
                    search: '',
                    payment: '',
                    payments: ['pendente', 'pago', 'atrasado'],

                    get all() {
                        return $q.awardRows(
                            $store.auction.awards,
                            $store.auction.lots,
                            $store.auction.auctions,
                            $store.auction.bidders
                        );
                    },
                    get rows() {
                        const q = this.search.trim().toLowerCase();
                        return this.all.filter((row) => {
                            if (this.payment && row.award.payment !== this.payment) return false;
                            if (!q) return true;
                            return (
                                row.lot.title.toLowerCase().includes(q) ||
                                (row.bidder ? row.bidder.name.toLowerCase().includes(q) : false)
                            );
                        });
                    },
                    get revenue() {
                        return this.all.reduce((sum, r) => sum + r.award.amount, 0);
                    },
                    get commission() {
                        return this.all.reduce((sum, r) => sum + r.award.commission, 0);
                    },
                    get pending() {
                        return this.all.filter((r) => r.award.payment !== 'pago').reduce((sum, r) => sum + r.total, 0);
                    },
                    updatePayment(lotId, status) {
                        $store.auction.setPayment(lotId, status);
                        $store.ui.notifySuccess($t('awards.updated'));
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
