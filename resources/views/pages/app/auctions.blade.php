<x-layout.app :pageTitle="$pageTitle ?? null">
    <div x-data="auctionsAdminPage()">
        <x-app.page-header title="$t('auctionsAdmin.title')" subtitle="$t('auctionsAdmin.subtitle')">
            <x-slot:action>
                <button type="button" @click="openNew()"
                    class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-4 text-sm font-medium text-white transition hover:bg-brand-600">
                    <x-icon name="plus" :size="18" />
                    <span x-text="$t('auctionsAdmin.new')"></span>
                </button>
            </x-slot:action>
        </x-app.page-header>

        <template x-if="rows.length > 0">
            <div class="surface-card overflow-hidden rounded-2xl border">
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[52rem] text-left text-sm">
                        <thead>
                            <tr class="border-b border-themed text-xs tracking-wider text-muted uppercase">
                                <th class="px-5 py-3 font-medium" x-text="$t('auctionsAdmin.columns.auction')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('auctionsAdmin.columns.period')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('auctionsAdmin.columns.lots')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('auctionsAdmin.columns.commission')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('auctionsAdmin.columns.auctioneer')"></th>
                                <th class="px-5 py-3 font-medium" x-text="$t('auctionsAdmin.columns.status')"></th>
                                <th class="px-5 py-3 text-right font-medium" x-text="$t('common.actions')"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="auction in rows" :key="auction.id">
                                <tr class="border-b border-themed last:border-0">
                                    <td class="max-w-[22rem] px-5 py-3">
                                        <a :href="`{{ url('/leilao') }}/${auction.slug}`"
                                            class="block truncate font-medium text-heading hover:text-brand-600 dark:hover:text-brand-400"
                                            x-text="auction.title"></a>
                                        <span class="block truncate text-xs text-muted" x-text="auction.location"></span>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-muted"
                                        x-text="$date(auction.opensAt) + ' — ' + $date(auction.closesAt)"></td>
                                    <td class="px-5 py-3 whitespace-nowrap">
                                        <span class="font-medium text-body" x-text="$q.lotsOfAuction($store.auction.lots, auction.id).length"></span>
                                        <span class="ml-2 text-xs text-muted"
                                            x-text="$moneyCompact($q.auctionVolume($store.auction.lots, $store.auction.bids, auction.id))"></span>
                                    </td>
                                    <td class="px-5 py-3 whitespace-nowrap text-body" x-text="auction.commissionPercent + '%'"></td>
                                    <td class="max-w-[12rem] truncate px-5 py-3 text-body"
                                        x-text="auctioneerName(auction.auctioneerId)"></td>
                                    <td class="px-5 py-3"><x-au.auction-status-pill status="auction.status" /></td>
                                    <td class="px-5 py-3">
                                        <div class="flex items-center justify-end gap-1">
                                            <button type="button" @click="openEdit(auction)" :title="$t('common.edit')" :aria-label="$t('common.edit')"
                                                class="rounded-lg border border-themed p-2 text-muted transition hover:text-brand-600">
                                                <x-icon name="edit" :size="15" />
                                            </button>
                                            <button type="button" @click="remove(auction)" :title="$t('common.remove')" :aria-label="$t('common.remove')"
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
                <x-ui.empty-state icon="gavel" title="$t('auctionsAdmin.empty')" description="$t('auctionsAdmin.emptyDesc')">
                    <button type="button" @click="openNew()"
                        class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                        x-text="$t('auctionsAdmin.new')"></button>
                </x-ui.empty-state>
            </div>
        </template>

        <x-ui.modal open="open" close="open = false" size="xl"
            title="form.id ? $t('auctionsAdmin.edit') : $t('auctionsAdmin.create')">
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.title')"></label>
                    <input x-model="form.title" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.description')"></label>
                    <textarea rows="3" x-model="form.description"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent p-3 text-sm text-body outline-none focus:border-brand-300"></textarea>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.opensAt')"></label>
                    <input type="datetime-local" x-model="form.opensAt" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.closesAt')"></label>
                    <input type="datetime-local" x-model="form.closesAt" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.commission')"></label>
                    <input type="number" min="0" max="30" step="0.5" x-model.number="form.commissionPercent"
                        class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.status')"></label>
                    <select x-model="form.status" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300">
                        <template x-for="status in statuses" :key="status">
                            <option :value="status" x-text="$t('status.auction.' + status)"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.auctioneer')"></label>
                    <select x-model.number="form.auctioneerId" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300">
                        <template x-for="a in $store.auction.auctioneers" :key="a.id">
                            <option :value="a.id" x-text="a.name"></option>
                        </template>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.location')"></label>
                    <input x-model="form.location" class="focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300" />
                </div>

                <div class="sm:col-span-2">
                    <p class="mb-1.5 text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.categories')"></p>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="category in $store.auction.categories" :key="category.id">
                            <button type="button" @click="toggleCategory(category.id)"
                                class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-medium transition"
                                :class="form.categoryIds.includes(category.id)
                                    ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                                    : 'border-themed text-body hover:text-heading'">
                                <x-ui.icon-dyn expr="category.icon" :names="['truck', 'home', 'wrench', 'cpu', 'palette', 'gem']" :size="13" />
                                <span x-text="category.name"></span>
                            </button>
                        </template>
                    </div>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.notice')"></label>
                    <textarea rows="4" x-model="form.notice"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent p-3 text-sm text-body outline-none focus:border-brand-300"></textarea>
                    <p class="mt-1 text-xs text-muted" x-text="$t('auctionsAdmin.form.noticeHint')"></p>
                </div>

                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('auctionsAdmin.form.paymentTerms')"></label>
                    <textarea rows="3" x-model="form.paymentTerms"
                        class="focus-ring w-full rounded-lg border border-themed bg-transparent p-3 text-sm text-body outline-none focus:border-brand-300"></textarea>
                    <p class="mt-1 text-xs text-muted" x-text="$t('auctionsAdmin.form.paymentTermsHint')"></p>
                </div>
            </div>

            <x-slot:footer>
                <button type="button" @click="open = false"
                    class="rounded-lg border border-themed px-4 py-2 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800"
                    x-text="$t('common.cancel')"></button>
                <button type="button" @click="submit()"
                    class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white transition hover:bg-brand-600"
                    x-text="$t('common.save')"></button>
            </x-slot:footer>
        </x-ui.modal>
    </div>

    @push('scripts')
        <script>
            function auctionsAdminPage() {
                const blank = () => ({
                    id: null,
                    title: '',
                    description: '',
                    notice: '',
                    paymentTerms: '',
                    opensAt: auFormat.toInputDateTime(new Date().toISOString()),
                    closesAt: auFormat.toInputDateTime(new Date(Date.now() + 7 * 86400000).toISOString()),
                    commissionPercent: 5,
                    auctioneerId: 1,
                    status: 'agendado',
                    location: '',
                    categoryIds: [],
                });

                return {
                    open: false,
                    statuses: ['agendado', 'aberto', 'encerrado'],
                    form: blank(),

                    get rows() {
                        return [...$store.auction.auctions].sort((a, b) => String(b.opensAt).localeCompare(String(a.opensAt)));
                    },
                    auctioneerName(id) {
                        const a = $q.auctioneerById($store.auction.auctioneers, id);
                        return a ? a.name : '—';
                    },
                    openNew() {
                        this.form = blank();
                        this.form.auctioneerId = $store.auction.auctioneers[0]?.id ?? 1;
                        this.open = true;
                    },
                    openEdit(auction) {
                        this.form = {
                            id: auction.id,
                            title: auction.title,
                            description: auction.description,
                            notice: auction.notice.join('\n'),
                            paymentTerms: auction.paymentTerms.join('\n'),
                            opensAt: auFormat.toInputDateTime(auction.opensAt),
                            closesAt: auFormat.toInputDateTime(auction.closesAt),
                            commissionPercent: auction.commissionPercent,
                            auctioneerId: auction.auctioneerId,
                            status: auction.status,
                            location: auction.location,
                            categoryIds: [...auction.categoryIds],
                        };
                        this.open = true;
                    },
                    toggleCategory(id) {
                        const i = this.form.categoryIds.indexOf(id);
                        if (i === -1) this.form.categoryIds.push(id);
                        else this.form.categoryIds.splice(i, 1);
                    },
                    submit() {
                        const lines = (text) => String(text).split('\n').map((l) => l.trim()).filter(Boolean);
                        $store.auction.saveAuction({
                            id: this.form.id || undefined,
                            title: this.form.title || $t('auctionsAdmin.new'),
                            description: this.form.description,
                            notice: lines(this.form.notice),
                            paymentTerms: lines(this.form.paymentTerms),
                            opensAt: auFormat.fromInputDateTime(this.form.opensAt),
                            closesAt: auFormat.fromInputDateTime(this.form.closesAt),
                            commissionPercent: Number(this.form.commissionPercent) || 0,
                            auctioneerId: Number(this.form.auctioneerId),
                            status: this.form.status,
                            location: this.form.location,
                            categoryIds: this.form.categoryIds,
                        });
                        this.open = false;
                        $store.ui.notifySuccess($t('auctionsAdmin.saved'));
                    },
                    remove(auction) {
                        if (!window.confirm($t('auctionsAdmin.confirmRemove', { title: auction.title }))) return;
                        $store.auction.removeAuction(auction.id);
                        $store.ui.notify($t('auctionsAdmin.removed'), 'warning');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
