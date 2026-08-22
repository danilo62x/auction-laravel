@props(['status' => "''"])
{{-- Situação do pagamento — porte de PaymentPill em components/au/StatusPill.tsx. --}}
@php
    $color = "({ pendente: 'warning', pago: 'success', atrasado: 'error' })[" . $status . ']';
    $label = '$t(\'status.payment.\' + ' . $status . ')';
@endphp
<x-ui.badge :color="$color" dot>
    <span x-text="{{ $label }}"></span>
</x-ui.badge>
