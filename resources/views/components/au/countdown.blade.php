@props([
    'target' => "''",
    'size' => 'md',
    'mode' => 'closes',
    'withLabel' => false,
    'withIcon' => false,
    'class' => '',
])
{{-- Cronômetro do lote — porte de components/au/Countdown.tsx.
     O magic `$clock` lê `$store.clock.now`, então a página inteira roda com um
     único temporizador de 1 s; um setInterval por card travaria a lista. --}}
@php
    $textSize = ['sm' => 'text-xs', 'md' => 'text-sm', 'lg' => 'text-lg'][$size] ?? 'text-sm';
    $iconSize = $size === 'lg' ? 18 : 14;
    $expr = '$clock(' . $target . ", '" . $mode . "')";
@endphp
<span x-data class="inline-flex items-center gap-1.5 tabular-nums {{ $textSize }} {{ $class }}"
    :class="{{ $expr }}.tone" :title="{{ $expr }}.title">
    @if ($withIcon)
        <x-ui.icon-dyn :expr="$expr . '.icon'" :names="['clock', 'timer']" :size="$iconSize" />
    @endif
    @if ($withLabel)
        <span class="font-normal text-muted" x-show="!{{ $expr }}.expired" x-text="{{ $expr }}.label"></span>
    @endif
    <span x-text="{{ $expr }}.text"></span>
</span>
