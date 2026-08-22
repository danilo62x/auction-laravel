@props(['auction' => 'auction'])
{{-- Cartão de pregão — porte de components/au/AuctionCard.tsx. --}}
@php
    $scope = '{
        get row() { return ' . $auction . ' },
        get count() { return $q.lotsOfAuction($store.auction.lots, this.row.id).length },
        get auctioneer() { return $q.auctioneerById($store.auction.auctioneers, this.row.auctioneerId) },
    }';
@endphp
<div x-data="{{ $scope }}"
    class="surface-card group flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border transition hover:shadow-theme-lg">
    <a :href="`{{ url('/leilao') }}/${row.slug}`" class="relative block">
        <img :src="$img(row.coverSeed, 800, 450)" :alt="row.title" loading="lazy"
            class="aspect-[16/9] w-full object-cover" />
        <span class="absolute top-3 left-3">
            <x-au.auction-status-pill status="row.status" />
        </span>
    </a>

    <div class="flex min-w-0 flex-1 flex-col p-5">
        <a :href="`{{ url('/leilao') }}/${row.slug}`" class="min-w-0">
            <h3 class="line-clamp-2 text-lg font-semibold text-heading transition group-hover:text-brand-600 dark:group-hover:text-brand-400"
                x-text="row.title"></h3>
        </a>
        <p class="mt-2 line-clamp-2 text-sm text-muted" x-text="row.description"></p>

        <dl class="mt-4 grid grid-cols-2 gap-3 text-xs">
            <div class="min-w-0">
                <dt class="text-muted" x-text="$t('auctions.opensAt')"></dt>
                <dd class="truncate font-medium text-body" x-text="$date(row.opensAt)"></dd>
            </div>
            <div class="min-w-0">
                <dt class="text-muted" x-text="$t('auctions.closesAt')"></dt>
                <dd class="truncate font-medium text-body" x-text="$date(row.closesAt)"></dd>
            </div>
            <div class="min-w-0">
                <dt class="text-muted" x-text="$t('auctions.auctioneer')"></dt>
                <dd class="truncate font-medium text-body" x-text="auctioneer ? auctioneer.name : '—'"></dd>
            </div>
            <div class="min-w-0">
                <dt class="text-muted" x-text="$t('auctions.commission')"></dt>
                <dd class="truncate font-medium text-body" x-text="row.commissionPercent + '%'"></dd>
            </div>
        </dl>

        <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-themed pt-4">
            <span class="inline-flex items-center gap-1.5 text-xs text-muted">
                <x-icon name="package" :size="14" />
                <span x-text="$t('common.lotsCount', { count })"></span>
            </span>
            <template x-if="row.status === 'aberto'">
                <span class="contents"><x-au.countdown target="row.closesAt" size="sm" withIcon /></span>
            </template>
            <template x-if="row.status === 'agendado'">
                <span class="contents"><x-au.countdown target="row.opensAt" size="sm" mode="opens" withIcon /></span>
            </template>
            <template x-if="row.status === 'encerrado'">
                <span class="text-xs text-muted" x-text="$date(row.closesAt)"></span>
            </template>
        </div>

        <a :href="`{{ url('/leilao') }}/${row.slug}`"
            class="mt-4 inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
            <span x-text="$t('auctions.view')"></span>
            <x-icon name="arrow-right" :size="15" />
        </a>
    </div>
</div>
