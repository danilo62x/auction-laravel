<x-layout.public :pageTitle="$pageTitle ?? null">
    <div class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8" x-data="auctionsPage()">
        <header class="mb-8">
            <h1 class="text-title-sm font-bold text-heading" x-text="$t('auctions.title')"></h1>
            <p class="mt-1 text-sm text-muted" x-text="$t('auctions.subtitle')"></p>
        </header>

        <div class="mb-6 flex flex-wrap items-center gap-2">
            <template x-for="value in filters" :key="value">
                <button type="button" @click="filter = value"
                    class="rounded-full px-4 py-2 text-sm font-medium transition"
                    :class="filter === value ? 'bg-brand-500 text-white' : 'surface-card border border-themed text-body hover:text-heading'"
                    x-text="value === 'all' ? $t('auctions.filterAll') : $t('status.auction.' + value)"></button>
            </template>

            <template x-if="category">
                <button type="button" @click="clearCategory()"
                    class="ml-auto inline-flex items-center gap-2 rounded-full border border-brand-300 bg-brand-50 px-4 py-2 text-sm font-medium text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                    <x-ui.icon-dyn expr="category.icon" :names="['truck', 'home', 'wrench', 'cpu', 'palette', 'gem']" :size="14" />
                    <span x-text="category.name"></span>
                    <x-icon name="x" :size="14" />
                </button>
            </template>
        </div>

        <template x-if="list.length > 0">
            <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                <template x-for="auction in list" :key="auction.id">
                    <div class="min-w-0"><x-au.auction-card auction="auction" /></div>
                </template>
            </div>
        </template>

        <template x-if="list.length === 0">
            <div class="surface-card rounded-2xl border">
                <x-ui.empty-state icon="gavel" title="$t('auctions.empty')" description="$t('auctions.emptyDesc')">
                    <button type="button" @click="filter = 'all'; clearCategory()"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('common.clearFilters')"></button>
                </x-ui.empty-state>
            </div>
        </template>
    </div>

    @push('scripts')
        <script>
            function auctionsPage() {
                return {
                    filter: 'all',
                    categorySlug: new URLSearchParams(window.location.search).get('categoria') || '',
                    filters: ['all', 'aberto', 'agendado', 'encerrado'],

                    get category() {
                        return this.categorySlug
                            ? $q.categoryBySlug($store.auction.categories, this.categorySlug) || null
                            : null;
                    },
                    get list() {
                        let out = [...$store.auction.auctions];
                        if (this.filter !== 'all') out = out.filter((a) => a.status === this.filter);
                        if (this.category) out = out.filter((a) => a.categoryIds.includes(this.category.id));
                        const order = { aberto: 0, agendado: 1, encerrado: 2 };
                        return out.sort(
                            (a, b) => order[a.status] - order[b.status] || String(a.closesAt).localeCompare(String(b.closesAt))
                        );
                    },
                    clearCategory() {
                        this.categorySlug = '';
                        const url = new URL(window.location.href);
                        url.searchParams.delete('categoria');
                        window.history.replaceState({}, '', url);
                    },
                };
            }
        </script>
    @endpush
</x-layout.public>
