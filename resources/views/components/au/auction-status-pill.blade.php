@props(['status' => "''"])
{{-- Situação do pregão — porte de AuctionStatusPill em components/au/StatusPill.tsx. --}}
@php
    $color = "({ agendado: 'warning', aberto: 'success', encerrado: 'gray' })[" . $status . ']';
    $label = '$t(\'status.auction.\' + ' . $status . ')';
@endphp
<x-ui.badge :color="$color" dot>
    <span x-text="{{ $label }}"></span>
</x-ui.badge>
