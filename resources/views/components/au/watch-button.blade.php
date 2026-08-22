@props([
    'lotId' => '0',
    'variant' => 'icon',
])
{{-- Liga e desliga o acompanhamento do lote — porte de components/au/WatchButton.tsx.
     O aviso precisa do estado ANTES do toggle, por isso o método guarda `was`. --}}
@php
    $scope = '{
        get active() { return $store.watch.watched.includes(' . $lotId . ') },
        toggle() {
            const was = this.active;
            $store.watch.toggleWatch(' . $lotId . ');
            $store.ui.notify(was ? $t(\'lot.watchRemoved\') : $t(\'lot.watchAdded\'), was ? \'info\' : \'success\');
        },
    }';
@endphp
@if ($variant === 'full')
    <button type="button" x-data="{{ $scope }}" @click.prevent.stop="toggle()" :aria-pressed="active"
        class="focus-ring inline-flex h-11 w-full items-center justify-center gap-2 rounded-lg border px-4 text-sm font-medium transition"
        :class="active
            ? 'border-brand-500 bg-brand-50 text-brand-600 dark:bg-brand-500/15 dark:text-brand-400'
            : 'border-themed text-body hover:bg-gray-50 dark:hover:bg-gray-800'">
        <x-icon name="bookmark" :size="16" />
        <span x-text="active ? $t('lot.watching') : $t('lot.watch')"></span>
    </button>
@else
    <button type="button" x-data="{{ $scope }}" @click.prevent.stop="toggle()" :aria-pressed="active"
        :aria-label="active ? $t('lot.watching') : $t('lot.watch')" :title="active ? $t('lot.watching') : $t('lot.watch')"
        class="flex h-9 w-9 items-center justify-center rounded-full backdrop-blur transition"
        :class="active ? 'bg-brand-500 text-white' : 'bg-white/85 text-gray-700 hover:bg-white dark:bg-gray-900/80 dark:text-gray-200'">
        <x-icon name="bookmark" :size="16" />
    </button>
@endif
