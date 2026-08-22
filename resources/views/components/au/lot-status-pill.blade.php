@props(['status' => "''"])
{{-- Situação do lote — porte de LotStatusPill em components/au/StatusPill.tsx.
     `sem-lance` vira `semLance` para não usar hífen na chave de tradução. --}}
@php
    $color = "({ aberto: 'success', arrematado: 'brand', 'sem-lance': 'gray', retirado: 'error' })[" . $status . ']';
    $key = "({ aberto: 'aberto', arrematado: 'arrematado', 'sem-lance': 'semLance', retirado: 'retirado' })[" . $status . ']';
    $label = '$t(\'status.lot.\' + ' . $key . ')';
@endphp
<x-ui.badge :color="$color" dot>
    <span x-text="{{ $label }}"></span>
</x-ui.badge>
