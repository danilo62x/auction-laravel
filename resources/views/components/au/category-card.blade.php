@props([
    'category' => 'category',
    'count' => '0',
])
{{-- Cartão de categoria — porte de components/au/CategoryCard.tsx. --}}
<a x-data="{ get cat() { return {{ $category }} }, get n() { return {{ $count }} } }"
    :href="`{{ url('/leiloes') }}?categoria=${cat.slug}`"
    class="surface-card group flex items-center gap-4 rounded-2xl border p-4 transition hover:shadow-theme-md">
    <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl"
        :style="`background-color: ${cat.color}1f; color: ${cat.color}`">
        <x-ui.icon-dyn expr="cat.icon" :names="['truck', 'home', 'wrench', 'cpu', 'palette', 'gem']" :size="22" />
    </span>
    <span class="min-w-0 flex-1">
        <span class="block truncate font-semibold text-heading transition group-hover:text-brand-600 dark:group-hover:text-brand-400"
            x-text="cat.name"></span>
        <span class="block text-xs text-muted" x-text="$t('home.categories.lots', { count: n })"></span>
    </span>
    <x-icon name="chevron-right" :size="16" class="shrink-0 text-gray-400" />
</a>
