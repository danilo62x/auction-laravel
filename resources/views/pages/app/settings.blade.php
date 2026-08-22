<x-layout.app :pageTitle="$pageTitle ?? null">
    @php
        $control = 'focus-ring h-11 w-full rounded-lg border border-themed bg-transparent px-3 text-sm text-body outline-none focus:border-brand-300';
        // O array de abas sobe para o @php: aspas escapadas dentro do atributo
        // encerrariam o atributo HTML e as abas sumiriam sem erro nenhum.
        $tabs = [
            ['label' => "\$t('settings.tabs.profile')", 'icon' => 'user'],
            ['label' => "\$t('settings.tabs.house')", 'icon' => 'briefcase'],
            ['label' => "\$t('settings.tabs.rules')", 'icon' => 'shield'],
            ['label' => "\$t('settings.tabs.preferences')", 'icon' => 'settings'],
        ];
        $ruleKeys = ['autoExtend', 'requireDocs', 'hideReserve'];
    @endphp

    <div x-data="settingsPage()">
        <x-app.page-header title="$t('settings.title')" subtitle="$t('settings.subtitle')" />

        <div class="surface-card rounded-2xl border p-5">
            <x-ui.tabs :tabs="$tabs" model="tab" />

            {{-- ---- Perfil ---- --}}
            <div x-show="tab === 0" class="mt-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.name')"></label>
                        <input x-model="profile.name" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.email')"></label>
                        <input type="email" x-model="profile.email" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.role')"></label>
                        <input x-model="profile.role" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.registration')"></label>
                        <input x-model="profile.registration" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.profile.phone')"></label>
                        <input x-model="profile.phone" class="{{ $control }}" />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="button" @click="saveProfile()"
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="check" :size="16" />
                            <span x-text="$t('common.save')"></span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ---- Casa de leilões ---- --}}
            <div x-show="tab === 1" x-cloak class="mt-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.house.name')"></label>
                        <input x-model="house.name" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.house.document')"></label>
                        <input x-model="house.document" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.house.city')"></label>
                        <input x-model="house.city" class="{{ $control }}" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.house.address')"></label>
                        <input x-model="house.address" class="{{ $control }}" />
                    </div>
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.house.site')"></label>
                        <input x-model="house.site" class="{{ $control }}" />
                    </div>
                    <div class="sm:col-span-2">
                        <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))"
                            class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                            <x-icon name="check" :size="16" />
                            <span x-text="$t('common.save')"></span>
                        </button>
                    </div>
                </div>
            </div>

            {{-- ---- Regras padrão ---- --}}
            <div x-show="tab === 2" x-cloak class="mt-5">
                <div class="space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.rules.commission')"></label>
                            <input type="number" min="0" max="30" step="0.5" x-model.number="rules.commission" class="{{ $control }}" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.rules.increment')"></label>
                            <input type="number" min="1" step="50" x-model.number="rules.increment" class="{{ $control }}" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.rules.paymentDays')"></label>
                            <input type="number" min="0" x-model.number="rules.paymentDays" class="{{ $control }}" />
                        </div>
                        <div>
                            <label class="mb-1.5 block text-sm font-medium text-heading" x-text="$t('settings.rules.withdrawalDays')"></label>
                            <input type="number" min="0" x-model.number="rules.withdrawalDays" class="{{ $control }}" />
                        </div>
                    </div>

                    <ul class="divide-y divide-themed">
                        @foreach ($ruleKeys as $key)
                            <li class="flex items-center justify-between gap-4 py-3">
                                <span class="min-w-0 text-sm text-body" x-text="$t('settings.rules.{{ $key }}')"></span>
                                <x-ui.switch-toggle checked="rules.{{ $key }}" change="rules.{{ $key }} = !rules.{{ $key }}" />
                            </li>
                        @endforeach
                    </ul>

                    <button type="button" @click="$store.ui.notifySuccess($t('settings.saved'))"
                        class="inline-flex h-11 items-center gap-2 rounded-lg bg-brand-500 px-5 text-sm font-medium text-white transition hover:bg-brand-600">
                        <x-icon name="check" :size="16" />
                        <span x-text="$t('common.save')"></span>
                    </button>
                </div>
            </div>

            {{-- ---- Preferências ---- --}}
            <div x-show="tab === 3" x-cloak class="mt-5">
                <div class="space-y-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-heading" x-text="$t('settings.preferences.darkMode')"></p>
                            <p class="mt-0.5 text-xs text-muted" x-text="$t('settings.preferences.darkModeHint')"></p>
                        </div>
                        <x-ui.switch-toggle checked="$store.ui.darkMode" change="$store.ui.toggleDarkMode()" />
                    </div>

                    <div>
                        <p class="mb-2 text-sm font-medium text-heading" x-text="$t('settings.preferences.language')"></p>
                        <div class="flex flex-wrap gap-2">
                            <template x-for="lang in $store.ui.languages" :key="lang.code">
                                <button type="button" @click="$store.ui.setLang(lang.code)"
                                    class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium transition"
                                    :class="$store.ui.lang === lang.code
                                        ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
                                        : 'border-themed text-body hover:text-heading'">
                                    <span aria-hidden x-text="lang.flag"></span>
                                    <span x-text="lang.label"></span>
                                </button>
                            </template>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-4 border-t border-themed pt-5">
                        <span class="min-w-0 text-sm text-body" x-text="$t('settings.preferences.emailAlerts')"></span>
                        <x-ui.switch-toggle checked="emailAlerts" change="emailAlerts = !emailAlerts" />
                    </div>

                    <div class="border-t border-themed pt-5">
                        <button type="button" @click="$store.ui.openCookieBanner()"
                            class="inline-flex h-11 items-center gap-2 rounded-lg border border-themed px-4 text-sm font-medium text-body transition hover:bg-gray-50 dark:hover:bg-gray-800">
                            <x-icon name="cookie" :size="16" />
                            <span x-text="$t('settings.preferences.cookieBanner')"></span>
                        </button>
                    </div>

                    <div class="rounded-xl border border-error-200 bg-error-50 p-5 dark:border-error-500/30 dark:bg-error-500/10">
                        <p class="text-sm font-semibold text-error-700 dark:text-error-500" x-text="$t('settings.danger.title')"></p>
                        <p class="mt-1 text-xs text-muted" x-text="$t('settings.danger.text')"></p>
                        <button type="button" @click="resetData()"
                            class="mt-4 inline-flex h-10 items-center gap-2 rounded-lg bg-error-500 px-4 text-sm font-medium text-white transition hover:bg-error-600">
                            <x-icon name="refresh-cw" :size="16" />
                            <span x-text="$t('settings.danger.button')"></span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            function settingsPage() {
                return {
                    tab: 0,
                    emailAlerts: true,
                    profile: {
                        name: '',
                        email: '',
                        role: '',
                        registration: '',
                        phone: '(11) 3255-4180',
                    },
                    house: {
                        name: 'Martelo Leilões Ltda.',
                        document: '18.***.***/0001-92',
                        address: 'Rua Boa Vista, 254 — conjunto 91',
                        city: 'São Paulo/SP',
                        site: 'martelo.com.br',
                    },
                    rules: {
                        commission: 5,
                        increment: 500,
                        paymentDays: 2,
                        withdrawalDays: 10,
                        autoExtend: true,
                        requireDocs: true,
                        hideReserve: true,
                    },

                    init() {
                        const user = $store.auth.user;
                        if (!user) return;
                        this.profile.name = user.name ?? '';
                        this.profile.email = user.email ?? '';
                        this.profile.role = user.role ?? '';
                        this.profile.registration = user.registration ?? '';
                    },
                    saveProfile() {
                        $store.auth.updateProfile({
                            name: this.profile.name,
                            email: this.profile.email,
                            role: this.profile.role,
                            registration: this.profile.registration,
                        });
                        $store.ui.notifySuccess($t('settings.saved'));
                    },
                    resetData() {
                        $store.auction.reset();
                        $store.ui.notify($t('settings.danger.done'), 'warning');
                    },
                };
            }
        </script>
    @endpush
</x-layout.app>
