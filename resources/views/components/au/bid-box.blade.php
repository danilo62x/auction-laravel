@props(['lot' => 'lot'])
{{-- Caixa de lance — porte de components/au/BidBox.tsx.

     Concentra as regras que este template precisa acertar: preço derivado do
     maior lance válido, incremento mínimo obrigatório, cronômetro em tempo real,
     lance automático com teto e comissão calculada sobre o arremate. --}}
@php
$scope = <<<'JS'
{
    amount: '',
    autoOn: false,
    maxAmount: '',
    error: '',
    quickSteps: [1, 2, 5],

    init() {
        this.amount = String(this.minimum);
        // Quando alguém cobre o lance, o mínimo muda e o campo acompanha.
        this.$watch('minimum', (value) => { this.amount = String(value); });
    },

    get row() { return __LOT__ },
    get auction() { return $q.auctionById($store.auction.auctions, this.row.auctionId) },
    get price() { return $q.currentPrice(this.row, $store.auction.bids) },
    get minimum() { return $q.minimumBid(this.row, $store.auction.bids) },
    get count() { return $q.bidCount($store.auction.bids, this.row.id) },
    get leading() { return $q.topBid($store.auction.bids, this.row.id) },
    get winning() { return this.leading && this.leading.bidderId === window.VISITOR_BIDDER_ID },
    get iBid() {
        return $store.auction.bids.some((b) => b.lotId === this.row.id && b.bidderId === window.VISITOR_BIDDER_ID && !b.canceled);
    },
    get myAuto() { return $store.auction.autoBids.find((a) => a.lotId === this.row.id && a.bidderId === window.VISITOR_BIDDER_ID) },
    get award() { return $q.awardOfLot($store.auction.awards, this.row.id) },
    get winner() { return this.award ? $q.bidderById($store.auction.bidders, this.award.bidderId) : null },
    get left() { return $q.timeLeft(this.row.closesAt, $store.clock.now) },
    get live() { return this.row.status === 'aberto' && this.auction && this.auction.status === 'aberto' && !this.left.expired },
    get scheduled() { return this.auction && this.auction.status === 'agendado' },
    get reserveUnmet() { return $q.reserveUnmet(this.row, $store.auction.bids) },
    get totalWithCommission() {
        if (!this.auction) return this.price;
        return this.price + $q.commissionOf(this.price, this.auction.commissionPercent);
    },
    quickValue(step) { return this.minimum + this.row.increment * (step - 1) },

    submit() {
        this.error = '';

        const value = Number(this.amount);
        if (!Number.isFinite(value) || value <= 0) {
            this.error = $t('bid.errorInvalid');
            return;
        }

        const ceiling = this.autoOn ? Number(this.maxAmount) : NaN;
        const result = $store.auction.placeBid({
            lotId: this.row.id,
            bidderId: window.VISITOR_BIDDER_ID,
            amount: value,
            maxAmount: this.autoOn && Number.isFinite(ceiling) && ceiling >= value ? ceiling : null,
        });

        if (!result.ok) {
            if (result.error === 'below-minimum') {
                this.error = $t('bid.errorBelow', { value: $money(result.minimum ?? this.minimum) });
            } else if (result.error === 'blocked') {
                this.error = $t('bid.errorBlocked');
            } else if (result.error === 'over-limit') {
                this.error = $t('bid.errorLimit', { value: $money(result.limit ?? 0) });
            } else if (result.error === 'not-enabled') {
                this.error = $t('bid.errorNotEnabled');
            } else {
                this.error = $t('bid.errorClosed');
            }
            return;
        }

        if (result.bid) $store.watch.rememberBid(result.bid.id);
        $store.ui.notifySuccess($t('bid.success', { value: $money(value) }));

        // O robô de outro participante pode ter coberto na mesma hora.
        const covered = (result.autoBids || []).filter((b) => b.bidderId !== window.VISITOR_BIDDER_ID);
        if (covered.length) {
            $store.ui.notifyWarning($t('bid.outbidByAuto', { value: $money(covered[covered.length - 1].amount) }));
        }
    },

    turnAutoOff() {
        $store.auction.setAutoBid(this.row.id, window.VISITOR_BIDDER_ID, null);
        this.autoOn = false;
        this.maxAmount = '';
        $store.ui.notify($t('bid.autoCanceled'), 'info');
    },
}
JS;
$scope = str_replace('__LOT__', $lot, $scope);
$control = 'focus-ring h-12 w-full rounded-lg border border-themed bg-transparent px-3 text-base font-semibold text-heading outline-none focus:border-brand-300';
@endphp

<aside x-data="{{ $scope }}" class="surface-card rounded-2xl border p-5 shadow-theme-md">
    {{-- ---- Preço atual, sempre derivado do maior lance ---- --}}
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-xs text-muted" x-text="count ? $t('lot.currentPrice') : $t('lot.startPrice')"></p>
            <p class="truncate text-3xl font-bold text-heading" x-text="$money(price)"></p>
            <p class="mt-1 text-xs text-muted" x-text="count ? $t('common.bidsCount', { count }) : $t('lot.noBidsYet')"></p>
        </div>
        <div class="text-right">
            <template x-if="live">
                <div>
                    <p class="text-xs text-muted" x-text="$t('countdown.endsIn')"></p>
                    <x-au.countdown target="row.closesAt" size="lg" />
                </div>
            </template>
            <template x-if="!live && scheduled">
                <div>
                    <p class="text-xs text-muted" x-text="$t('countdown.opensIn')"></p>
                    <x-au.countdown target="auction.opensAt" size="lg" mode="opens" />
                </div>
            </template>
            <template x-if="!live && !scheduled">
                <p class="text-sm font-medium text-muted" x-text="$t('countdown.ended')"></p>
            </template>
        </div>
    </div>

    <template x-if="live && left.urgent">
        <p class="mt-3 inline-flex items-center gap-1.5 rounded-lg bg-error-50 px-3 py-1.5 text-xs font-medium text-error-600 dark:bg-error-500/15 dark:text-error-500">
            <x-icon name="timer" :size="14" />
            <span x-text="$t('countdown.finalSeconds')"></span>
        </p>
    </template>

    {{-- ---- Situação do participante ---- --}}
    <template x-if="iBid && live">
        <p class="mt-4 rounded-lg px-3 py-2 text-sm font-medium"
            :class="winning
                ? 'bg-success-50 text-success-700 dark:bg-success-500/15 dark:text-success-500'
                : 'bg-warning-50 text-warning-700 dark:bg-warning-500/15 dark:text-warning-500'"
            x-text="winning ? $t('bid.winning') : $t('bid.outbid')"></p>
    </template>

    {{-- ---- Caixa de lance ----
         `novalidate`: a validação do lance é nossa — a mensagem precisa dizer o
         mínimo exato em vez do balão nativo do navegador. --}}
    <template x-if="live">
        <form @submit.prevent="submit()" novalidate class="mt-5 space-y-4">
            <div class="grid grid-cols-2 gap-3 text-sm">
                <div class="min-w-0">
                    <p class="text-xs text-muted" x-text="$t('lot.increment')"></p>
                    <p class="truncate font-medium text-body" x-text="$money(row.increment)"></p>
                </div>
                <div class="min-w-0 text-right">
                    <p class="text-xs text-muted" x-text="$t('lot.minimumNext')"></p>
                    <p class="truncate font-semibold text-brand-600 dark:text-brand-400" x-text="$money(minimum)"></p>
                </div>
            </div>

            <div>
                <label for="bid-amount" class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('bid.yourBid')"></label>
                <input id="bid-amount" type="number" inputmode="numeric" x-model="amount" :min="minimum" :step="row.increment"
                    class="{{ $control }}" />
                <p class="mt-1 text-xs text-muted" x-text="$t('bid.minimum', { value: $money(minimum) })"></p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs text-muted" x-text="$t('bid.quickBid')"></span>
                <template x-for="step in quickSteps" :key="step">
                    <button type="button" @click="amount = String(quickValue(step))"
                        class="rounded-full border border-themed px-3 py-1 text-xs font-medium text-body transition hover:border-brand-300 hover:text-brand-600"
                        x-text="$money(quickValue(step))"></button>
                </template>
            </div>

            <template x-if="error">
                <p class="flex items-start gap-2 rounded-lg bg-error-50 px-3 py-2 text-sm text-error-600 dark:bg-error-500/15 dark:text-error-500">
                    <x-icon name="alert-triangle" :size="16" class="mt-0.5" />
                    <span x-text="error"></span>
                </p>
            </template>

            <button type="submit"
                class="focus-ring flex h-12 w-full items-center justify-center gap-2 rounded-lg bg-brand-500 text-sm font-semibold text-white transition hover:bg-brand-600">
                <x-icon name="gavel" :size="18" />
                <span x-text="$t('bid.placeBid')"></span>
            </button>

            {{-- ---- Lance automático ---- --}}
            <div class="rounded-xl border border-dashed border-themed p-4">
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-sm font-medium text-heading" x-text="$t('bid.autoTitle')"></p>
                        <p class="mt-0.5 text-xs text-muted" x-text="$t('bid.autoHint')"></p>
                    </div>
                    <x-ui.switch-toggle checked="autoOn" change="autoOn = !autoOn" size="sm" />
                </div>

                <template x-if="autoOn">
                    <div class="mt-3">
                        <label for="bid-max" class="mb-1.5 block text-xs font-medium text-heading" x-text="$t('bid.autoMax')"></label>
                        <input id="bid-max" type="number" inputmode="numeric" x-model="maxAmount" :min="minimum"
                            :step="row.increment" :placeholder="String(minimum + row.increment * 5)"
                            class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                    </div>
                </template>

                <template x-if="myAuto">
                    <div class="mt-3 flex flex-wrap items-center justify-between gap-2 rounded-lg bg-brand-50 px-3 py-2 dark:bg-brand-500/10">
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-600 dark:text-brand-400">
                            <x-icon name="zap" :size="13" />
                            <span x-text="$t('bid.autoActive', { value: $money(myAuto.maxAmount) })"></span>
                        </span>
                        <button type="button" @click="turnAutoOff()"
                            class="text-xs font-medium text-error-500 hover:text-error-600" x-text="$t('bid.autoCancel')"></button>
                    </div>
                </template>
            </div>
        </form>
    </template>

    {{-- ---- Lote fora de lance ---- --}}
    <template x-if="!live">
        <div class="mt-5 space-y-3">
            <template x-if="scheduled">
                <p class="rounded-lg bg-warning-50 px-3 py-2 text-sm text-warning-700 dark:bg-warning-500/15 dark:text-warning-500"
                    x-text="$t('lot.auctionScheduled', { date: $datetime(auction.opensAt) })"></p>
            </template>

            <template x-if="!scheduled && row.status === 'arrematado' && award">
                <div class="rounded-xl bg-success-50 p-4 dark:bg-success-500/10">
                    <p class="inline-flex items-center gap-2 text-sm font-semibold text-success-700 dark:text-success-500">
                        <x-icon name="award" :size="16" />
                        <span x-text="$t('lot.sold', { value: $money(award.amount) })"></span>
                    </p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('lot.soldBy', { name: winner ? winner.name : '—' })"></p>
                    <dl class="mt-3 space-y-1 text-xs">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted" x-text="$t('myBids.commission')"></dt>
                            <dd class="font-medium text-body" x-text="$money(award.commission)"></dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted" x-text="$t('myBids.totalDue')"></dt>
                            <dd class="font-semibold text-heading" x-text="$money(award.amount + award.commission)"></dd>
                        </div>
                    </dl>
                </div>
            </template>

            <template x-if="!scheduled && row.status === 'retirado'">
                <p class="rounded-lg bg-gray-100 px-3 py-2 text-sm text-body dark:bg-gray-800" x-text="$t('lot.withdrawn')"></p>
            </template>

            {{-- Reserva não atingida: avisa sem nunca revelar o valor da reserva. --}}
            <template x-if="!scheduled && row.status !== 'retirado' && !(row.status === 'arrematado' && award) && reserveUnmet">
                <div class="rounded-xl bg-warning-50 p-4 dark:bg-warning-500/10">
                    <p class="inline-flex items-center gap-2 text-sm font-semibold text-warning-700 dark:text-warning-500">
                        <x-icon name="shield" :size="16" />
                        <span x-text="$t('lot.reserveNotMet')"></span>
                    </p>
                    <p class="mt-1 text-xs text-muted" x-text="$t('lot.reserveNotMetDesc')"></p>
                </div>
            </template>

            <template x-if="!scheduled && row.status !== 'retirado' && !(row.status === 'arrematado' && award) && !reserveUnmet">
                <p class="rounded-lg bg-gray-100 px-3 py-2 text-sm text-body dark:bg-gray-800" x-text="$t('lot.noSale')"></p>
            </template>
        </div>
    </template>

    {{-- ---- Reserva e comissão ---- --}}
    <div class="mt-5 space-y-2 border-t border-themed pt-4 text-xs text-muted">
        <template x-if="row.reservePrice !== null && live">
            <p class="flex items-start gap-2">
                <x-icon name="shield" :size="14" class="mt-0.5" />
                <span x-text="$t('lot.reserve') + ' ' + $t('lot.reserveHint')"></span>
            </p>
        </template>
        <template x-if="auction">
            <p class="flex items-start gap-2">
                <x-icon name="percent" :size="14" class="mt-0.5" />
                <span x-text="$t('bid.commissionNote', { percent: auction.commissionPercent })"></span>
            </p>
        </template>
        <template x-if="live && auction">
            <p class="flex items-start gap-2">
                <x-icon name="calculator" :size="14" class="mt-0.5" />
                <span>
                    <span x-text="$t('myBids.totalDue') + ': '"></span>
                    <strong class="font-semibold text-body" x-text="$money(totalWithCommission)"></strong>
                </span>
            </p>
        </template>
    </div>

    <div class="mt-4">
        <x-au.watch-button lotId="row.id" variant="full" />
    </div>
</aside>
