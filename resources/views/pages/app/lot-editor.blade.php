<x-layout.app :pageTitle="$pageTitle ?? null">
    @php
        $control = 'focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300';
        $area = 'focus-ring w-full rounded-lg border border-themed bg-transparent p-3 text-sm leading-relaxed text-body outline-none focus:border-brand-300';
        // Arrays de atributo de componente sobem para o @php: com aspas escapadas
        // dentro do atributo o Blade encerra o atributo e as abas somem sem erro.
        $tabs = [
            ['label' => "\$t('lotEditor.tabs.data')", 'icon' => 'file-text'],
            ['label' => "\$t('lotEditor.tabs.photos')", 'icon' => 'image'],
            ['label' => "\$t('lotEditor.tabs.price')", 'icon' => 'dollar'],
            ['label' => "\$t('lotEditor.tabs.bids')", 'icon' => 'gavel'],
        ];
        $crumbs = [
            ['label' => '', 'expr' => "\$t('appNav.lots')", 'href' => url('/app/lotes')],
            ['label' => '', 'expr' => "lot ? \$t('lotEditor.title', { number: lot.number }) : ''"],
        ];
    @endphp

    <div x-data="lotEditorPage({{ $lotId }})">
        <template x-if="!lot">
            <div class="flex min-h-[60vh] w-full flex-col items-center justify-center px-4 py-16 text-center">
                <span class="flex h-20 w-20 items-center justify-center rounded-3xl bg-brand-50 text-brand-500 dark:bg-brand-500/15">
                    <x-icon name="gavel" :size="36" />
                </span>
                <p class="mt-6 text-title-md font-bold text-heading">404</p>
                <h1 class="mt-1 text-xl font-semibold text-heading" x-text="$t('notFound.title')"></h1>
                <a href="{{ url('/app/lotes') }}"
                    class="mt-7 inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('lotEditor.backToList')"></a>
            </div>
        </template>

        <template x-if="lot">
            <div>
                <x-app.page-header title="title || lot.title" subtitle="auction ? auction.title : ''" :crumbs="$crumbs">
                    <x-slot:action>
                        <div class="flex items-center gap-2">
                            <a href="{{ url('/app/lotes') }}"
                                class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                                <x-icon name="chevron-left" :size="16" />
                                <span x-text="$t('lotEditor.backToList')"></span>
                            </a>
                            <button type="button" @click="save()"
                                class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                <x-icon name="check" :size="16" />
                                <span x-text="$t('common.save')"></span>
                            </button>
                        </div>
                    </x-slot:action>
                </x-app.page-header>

                <div class="mb-5 flex flex-wrap items-center gap-3">
                    <x-au.lot-status-pill status="lot.status" />
                    <a :href="`{{ url('/lote') }}/${lot.slug}`"
                        class="inline-flex items-center gap-1.5 text-xs font-medium text-brand-500 hover:text-brand-600">
                        <x-icon name="external-link" :size="13" />
                        <span x-text="$t('appNav.viewSite')"></span>
                    </a>
                </div>

                <div class="surface-card rounded-2xl border p-5">
                    <x-ui.tabs :tabs="$tabs" model="tab" />

                    {{-- ---- Dados ---- --}}
                    <div x-show="tab === 0" class="mt-5">
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.title')"></label>
                                <input x-model="title" class="{{ $control }}" />
                            </div>
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.description')"></label>
                                <textarea rows="4" x-model="description" class="{{ $area }}"></textarea>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.report')"></label>
                                <textarea rows="4" x-model="report" class="{{ $area }}"></textarea>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.category')"></label>
                                <select x-model.number="categoryId" class="{{ $control }}">
                                    <template x-for="c in $store.auction.categories" :key="c.id">
                                        <option :value="c.id" x-text="c.name"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.auction')"></label>
                                <select x-model.number="auctionId" class="{{ $control }}">
                                    <template x-for="a in $store.auction.auctions" :key="a.id">
                                        <option :value="a.id" x-text="a.title"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.status')"></label>
                                <select x-model="status" class="{{ $control }}">
                                    <template x-for="s in statuses" :key="s.value">
                                        <option :value="s.value" x-text="$t('status.lot.' + s.key)"></option>
                                    </template>
                                </select>
                            </div>
                            <div>
                                <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.data.closesAt')"></label>
                                <input type="datetime-local" x-model="closesAt" class="{{ $control }}" />
                            </div>
                        </div>
                    </div>

                    {{-- ---- Fotos ---- --}}
                    <div x-show="tab === 1" x-cloak class="mt-5">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div class="min-w-0">
                                <h3 class="text-sm font-medium text-heading" x-text="$t('lotEditor.photos.title')"></h3>
                                <p class="mt-0.5 text-xs text-muted" x-text="$t('lotEditor.photos.hint')"></p>
                            </div>
                            <div class="flex items-end gap-2">
                                <div>
                                    <label class="mb-1.5 block text-xs font-medium text-heading" x-text="$t('lotEditor.photos.seed')"></label>
                                    <input x-model="newSeed" placeholder="lote-foto-nova"
                                        class="focus-ring h-10 w-44 rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                                </div>
                                <button type="button" @click="addSeed()"
                                    class="inline-flex h-10 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                                    <x-icon name="upload" :size="16" />
                                    <span x-text="$t('lotEditor.photos.add')"></span>
                                </button>
                            </div>
                        </div>

                        <template x-if="seeds.length > 0">
                            <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                <template x-for="(seed, i) in seeds" :key="seed + '-' + i">
                                    <figure class="surface-card min-w-0 overflow-hidden rounded-xl border">
                                        <img :src="$img(seed, 480, 320)" :alt="seed" class="aspect-[3/2] w-full object-cover" />
                                        <figcaption class="flex items-center justify-between gap-2 p-3">
                                            <span class="min-w-0 truncate text-xs text-muted" x-text="seed"></span>
                                            <span class="flex shrink-0 items-center gap-1">
                                                <template x-if="i === 0">
                                                    <span class="rounded-full bg-brand-50 px-2 py-0.5 text-[11px] font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400"
                                                        x-text="$t('lotEditor.photos.cover')"></span>
                                                </template>
                                                <button type="button" @click="seeds.splice(i, 1)"
                                                    :title="$t('lotEditor.photos.remove')" :aria-label="$t('lotEditor.photos.remove')"
                                                    class="rounded-lg border border-themed p-1.5 text-muted transition hover:border-error-300 hover:text-error-500">
                                                    <x-icon name="trash" :size="14" />
                                                </button>
                                            </span>
                                        </figcaption>
                                    </figure>
                                </template>
                            </div>
                        </template>
                        <template x-if="seeds.length === 0">
                            <div>
                                <x-ui.empty-state icon="image" title="$t('lotEditor.photos.empty')" description="$t('lotEditor.photos.emptyDesc')" />
                            </div>
                        </template>
                    </div>

                    {{-- ---- Preço ---- --}}
                    <div x-show="tab === 2" x-cloak class="mt-5">
                        <div class="grid gap-5 lg:grid-cols-2">
                            <div class="space-y-4">
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.price.start')"></label>
                                    <input type="number" min="0" step="100" x-model.number="startPrice" class="{{ $control }}" />
                                </div>
                                <div>
                                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('lotEditor.price.increment')"></label>
                                    <input type="number" min="1" step="50" x-model.number="increment" class="{{ $control }}" />
                                </div>

                                <div class="rounded-xl border border-dashed border-themed p-4">
                                    <div class="flex items-start justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="text-sm font-medium text-heading" x-text="$t('lotEditor.price.reserveOn')"></p>
                                            <p class="mt-0.5 text-xs text-muted" x-text="$t('lotEditor.price.reserveHint')"></p>
                                        </div>
                                        <x-ui.switch-toggle checked="hasReserve" change="hasReserve = !hasReserve" size="sm" />
                                    </div>
                                    <template x-if="hasReserve">
                                        <div class="mt-3">
                                            <label class="mb-1.5 block text-xs font-medium text-heading" x-text="$t('lotEditor.price.reserve')"></label>
                                            <input type="number" min="0" step="100" x-model.number="reservePrice" class="{{ $control }}" />
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <div class="surface-card min-w-0 rounded-xl border p-5">
                                <p class="text-xs text-muted" x-text="$t('lotEditor.price.current')"></p>
                                <p class="mt-1 truncate text-2xl font-bold text-heading" x-text="$money(price)"></p>
                                <p class="mt-1 text-xs text-muted" x-text="$t('lotEditor.price.currentHint')"></p>

                                <dl class="mt-5 space-y-3 text-sm">
                                    <div class="flex items-center justify-between gap-3 border-t border-themed pt-3">
                                        <dt class="text-muted" x-text="$t('common.bidsCount', { count: $q.bidCount($store.auction.bids, lot.id) })"></dt>
                                        <dd class="font-medium text-body" x-text="$money(lot.startPrice)"></dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 border-t border-themed pt-3">
                                        <dt class="text-muted" x-text="$t('lotEditor.price.commission')"></dt>
                                        <dd class="font-medium text-body"
                                            x-text="(auction ? auction.commissionPercent : 0) + '% · ' + $money(commission)"></dd>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 border-t border-themed pt-3">
                                        <dt class="text-muted" x-text="$t('lotEditor.price.estimate')"></dt>
                                        <dd class="font-semibold text-heading" x-text="$money(price + commission)"></dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                    </div>

                    {{-- ---- Lances ---- --}}
                    <div x-show="tab === 3" x-cloak class="mt-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <h3 class="text-sm font-medium text-heading" x-text="$t('lotEditor.bids.title')"></h3>
                            <span class="text-xs text-muted" x-text="$t('common.bidsCount', { count: $q.bidCount($store.auction.bids, lot.id) })"></span>
                        </div>
                        <div class="mt-2">
                            <x-au.bid-history lotId="lot.id" :mask="false" :withCanceled="true" onCancel="onCancelBid(bid)" />
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function lotEditorPage(id) {
                return {
                    id,
                    tab: 0,
                    title: '',
                    description: '',
                    report: '',
                    categoryId: 1,
                    auctionId: 1,
                    status: 'aberto',
                    closesAt: '',
                    seeds: [],
                    newSeed: '',
                    startPrice: 0,
                    increment: 0,
                    hasReserve: false,
                    reservePrice: 0,
                    statuses: [
                        { value: 'aberto', key: 'aberto' },
                        { value: 'arrematado', key: 'arrematado' },
                        { value: 'sem-lance', key: 'semLance' },
                        { value: 'retirado', key: 'retirado' },
                    ],

                    get lot() {
                        return $q.lotById($store.auction.lots, this.id) || null;
                    },
                    get auction() {
                        return this.lot ? $q.auctionById($store.auction.auctions, this.lot.auctionId) : null;
                    },
                    get price() {
                        return this.lot ? $q.currentPrice(this.lot, $store.auction.bids) : 0;
                    },
                    get commission() {
                        return this.auction ? $q.commissionOf(this.price, this.auction.commissionPercent) : 0;
                    },

                    init() {
                        const lot = this.lot;
                        if (!lot) return;
                        this.title = lot.title;
                        this.description = lot.description;
                        this.report = lot.report;
                        this.categoryId = lot.categoryId;
                        this.auctionId = lot.auctionId;
                        this.status = lot.status;
                        this.closesAt = auFormat.toInputDateTime(lot.closesAt);
                        this.seeds = [...lot.seeds];
                        this.startPrice = lot.startPrice;
                        this.increment = lot.increment;
                        this.hasReserve = lot.reservePrice !== null;
                        this.reservePrice = lot.reservePrice ?? 0;
                    },
                    addSeed() {
                        const seed = this.newSeed.trim();
                        if (!seed) return;
                        this.seeds.push(seed);
                        this.newSeed = '';
                    },
                    save() {
                        if (!this.lot) return;
                        $store.auction.saveLot({
                            id: this.lot.id,
                            title: this.title,
                            description: this.description,
                            report: this.report,
                            categoryId: Number(this.categoryId),
                            auctionId: Number(this.auctionId),
                            status: this.status,
                            closesAt: auFormat.fromInputDateTime(this.closesAt),
                            seeds: [...this.seeds],
                            startPrice: Number(this.startPrice) || 0,
                            increment: Number(this.increment) || 1,
                            reservePrice: this.hasReserve ? Number(this.reservePrice) || 0 : null,
                        });
                        $store.ui.notifySuccess($t('lotEditor.saved'));
                    },
                    onCancelBid(bid) {
                        if (!window.confirm($t('lotEditor.bids.confirmCancel', { value: $money(bid.amount) }))) return;
                        $store.auction.cancelBid(bid.id);
                        $store.ui.notify($t('lotEditor.bids.canceled'), 'warning');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
