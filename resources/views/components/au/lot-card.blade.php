@props([
    'lot' => 'lot',
    'showAuction' => false,
    'view' => 'grid',
])
{{-- Cartão de lote — porte de components/au/LotCard.tsx.
     O preço nunca vem do lote: sai sempre do maior lance válido ($q.currentPrice). --}}
@php
    $scope = '{
        get row() { return ' . $lot . ' },
        get category() { return $q.categoryById($store.auction.categories, this.row.categoryId) },
        get auction() { return $q.auctionById($store.auction.auctions, this.row.auctionId) },
        get price() { return $q.currentPrice(this.row, $store.auction.bids) },
        get count() { return $q.bidCount($store.auction.bids, this.row.id) },
        get hasBids() { return this.count > 0 },
        get live() { return this.row.status === \'aberto\' && this.auction && this.auction.status === \'aberto\' },
        get topAmount() { const t = $q.topBid($store.auction.bids, this.row.id); return t ? t.amount : this.price },
    }';
    $iconNames = ['truck', 'home', 'wrench', 'cpu', 'palette', 'gem'];
@endphp

@if ($view === 'list')
    <a x-data="{{ $scope }}" :href="`{{ url('/lote') }}/${row.slug}`"
        class="surface-card flex gap-4 rounded-xl border p-3 transition hover:shadow-theme-md">
        <img :src="$img(row.seeds[0] || row.slug, 240, 200)" :alt="row.title" loading="lazy"
            class="h-24 w-28 shrink-0 rounded-lg object-cover sm:w-32" />
        <div class="flex min-w-0 flex-1 flex-col justify-between gap-2">
            <div class="min-w-0">
                <p class="truncate text-xs text-muted"
                    x-text="$t('lot.number', { number: row.number }) + (category ? ' · ' + category.name : '')"></p>
                <h3 class="mt-0.5 line-clamp-2 font-semibold text-heading" x-text="row.title"></h3>
            </div>
            <div class="flex flex-wrap items-end justify-between gap-2">
                <div class="min-w-0">
                    <p class="text-xs text-muted" x-text="hasBids ? $t('lot.currentPrice') : $t('lot.startPrice')"></p>
                    <p class="truncate text-lg font-bold text-heading" x-text="$money(price)"></p>
                </div>
                <div class="flex flex-col items-end gap-1">
                    <template x-if="live">
                        <span class="contents"><x-au.countdown target="row.closesAt" size="sm" withIcon /></span>
                    </template>
                    <template x-if="!live">
                        <span class="contents"><x-au.lot-status-pill status="row.status" /></span>
                    </template>
                    <span class="text-xs text-muted" x-text="$t('common.bidsCount', { count })"></span>
                </div>
            </div>
        </div>
    </a>
@else
    <div x-data="{{ $scope }}"
        class="surface-card group flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-lg">
        <a :href="`{{ url('/lote') }}/${row.slug}`" class="relative block">
            <img :src="$img(row.seeds[0] || row.slug, 640, 480)" :alt="row.title" loading="lazy"
                class="aspect-[4/3] w-full object-cover transition duration-300 group-hover:scale-[1.02]" />
            <span class="absolute top-3 left-3">
                <template x-if="live">
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-900/75 px-2.5 py-1 text-xs font-medium text-white backdrop-blur">
                        <x-icon name="gavel" :size="12" />
                        <span x-text="$t('lot.number', { number: row.number })"></span>
                    </span>
                </template>
                <template x-if="!live">
                    <span class="contents"><x-au.lot-status-pill status="row.status" /></span>
                </template>
            </span>
            <span class="absolute top-3 right-3">
                <x-au.watch-button lotId="row.id" />
            </span>
        </a>

        <div class="flex min-w-0 flex-1 flex-col p-4">
            @if ($showAuction)
                <template x-if="auction">
                    <p class="truncate text-xs text-muted" x-text="auction.title"></p>
                </template>
            @endif
            <a :href="`{{ url('/lote') }}/${row.slug}`" class="min-w-0">
                <h3 class="line-clamp-2 font-semibold text-heading transition group-hover:text-brand-600 dark:group-hover:text-brand-400"
                    x-text="row.title"></h3>
            </a>
            <template x-if="category">
                <p class="mt-1 inline-flex items-center gap-1.5 text-xs text-muted">
                    <x-ui.icon-dyn expr="category.icon" :names="$iconNames" :size="13" />
                    <span class="truncate" x-text="category.name"></span>
                </p>
            </template>

            <div class="mt-4 flex items-end justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-xs text-muted" x-text="hasBids ? $t('lot.currentPrice') : $t('lot.startPrice')"></p>
                    <p class="truncate text-lg font-bold text-heading" x-text="$money(price)"></p>
                </div>
                <span class="shrink-0 text-xs text-muted" x-text="$t('common.bidsCount', { count })"></span>
            </div>

            <div class="mt-4 flex items-center justify-between gap-2 border-t border-themed pt-3">
                <template x-if="live">
                    <span class="contents"><x-au.countdown target="row.closesAt" size="sm" withIcon /></span>
                </template>
                <template x-if="!live && row.status === 'arrematado'">
                    <span class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-600 dark:text-brand-400">
                        <x-icon name="award" :size="14" />
                        <span x-text="$money(topAmount)"></span>
                    </span>
                </template>
                <template x-if="!live && row.status !== 'arrematado'">
                    <span class="text-xs text-muted" x-text="$t('countdown.ended')"></span>
                </template>
                <a :href="`{{ url('/lote') }}/${row.slug}`"
                    class="inline-flex items-center gap-1 text-xs font-medium text-brand-500 transition hover:text-brand-600">
                    <span x-text="$t('common.details')"></span>
                    <x-icon name="chevron-right" :size="13" />
                </a>
            </div>
        </div>
    </div>
@endif
