@props([
    'lotId' => '0',
    'mask' => true,
    'withCanceled' => false,
    'limit' => 'null',
    'onCancel' => null,
])
{{-- Histórico de lances — porte de components/au/BidHistory.tsx.
     No site público o nome dos outros participantes sai mascarado. --}}
@php
    $source = $withCanceled ? 'allBidsOfLot' : 'bidsOfLot';
    $scope = '{
        get lotId() { return ' . $lotId . ' },
        get rows() {
            const list = $q.' . $source . '($store.auction.bids, this.lotId);
            const max = ' . $limit . ';
            return max ? list.slice(0, max) : list;
        },
        get leadingId() { const t = $q.topBid($store.auction.bids, this.lotId); return t ? t.id : null },
        bidderOf(bid) { return $q.bidderById($store.auction.bidders, bid.bidderId) },
        isMine(bid) { return bid.bidderId === window.VISITOR_BIDDER_ID },
        nameOf(bid) {
            const bidder = this.bidderOf(bid);
            if (!bidder) return \'—\';
            return (' . ($mask ? 'true' : 'false') . ' && !this.isMine(bid)) ? $q.maskName(bidder.name) : bidder.name;
        },
    }';
@endphp
<div x-data="{{ $scope }}">
    <template x-if="rows.length === 0">
        <div>
            <x-ui.empty-state icon="gavel" title="$t('lot.historyEmpty')" description="$t('lot.historyEmptyDesc')" />
        </div>
    </template>

    <template x-if="rows.length > 0">
        <ul class="divide-y divide-themed">
            <template x-for="bid in rows" :key="bid.id">
                <li class="flex items-center gap-3 py-3">
                    <x-ui.avatar src="bidderOf(bid) ? bidderOf(bid).avatar : null" name="bidderOf(bid) ? bidderOf(bid).name : ''" size="sm" />
                    <div class="min-w-0 flex-1">
                        <p class="flex flex-wrap items-center gap-1.5 text-sm font-medium text-heading">
                            <span class="truncate" x-text="nameOf(bid)"></span>
                            <template x-if="isMine(bid)">
                                <span class="contents">
                                    <x-ui.badge color="'brand'"><span x-text="$t('lot.you')"></span></x-ui.badge>
                                </span>
                            </template>
                            <template x-if="bid.auto">
                                <span class="inline-flex items-center gap-1 text-xs font-normal text-muted">
                                    <x-icon name="zap" :size="12" />
                                    <span x-text="$t('lot.auto')"></span>
                                </span>
                            </template>
                        </p>
                        <p class="text-xs text-muted" x-text="$datetime(bid.at)"></p>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-sm font-semibold" :class="bid.canceled ? 'text-muted line-through' : 'text-heading'"
                            x-text="$money(bid.amount)"></p>
                        <template x-if="bid.canceled">
                            <span class="text-xs text-error-500" x-text="$t('lot.canceled')"></span>
                        </template>
                        <template x-if="!bid.canceled && bid.id === leadingId">
                            <span class="text-xs font-medium text-success-600" x-text="$t('lot.leading')"></span>
                        </template>
                    </div>
                    @if ($onCancel)
                        <template x-if="!bid.canceled">
                            <button type="button" @click="{{ $onCancel }}"
                                :title="$t('lotEditor.bids.cancel')" :aria-label="$t('lotEditor.bids.cancel')"
                                class="shrink-0 rounded-lg border border-themed p-2 text-muted transition hover:border-error-300 hover:text-error-500">
                                <x-icon name="ban" :size="15" />
                            </button>
                        </template>
                    @endif
                </li>
            </template>
        </ul>
    </template>
</div>
