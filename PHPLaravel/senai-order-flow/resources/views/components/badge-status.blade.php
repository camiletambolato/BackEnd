@props(['status'])

@php
    $config = match(strtoupper((string)$status)) {
        'APROVADO', 'FATURADO', 'VIP' => 'bg-[#166534] text-[#bbf7d0]',
        'PENDENTE'                     => 'bg-[#854d0e] text-[#fef08a]',
        'CANCELADO', 'BLOQUEADO'       => 'bg-[#991b1b] text-[#fecaca]',
        default                        => 'bg-[#334155] text-[#cbd5e1]',
    };
@endphp

<span class="{{ $config }} inline-block rounded px-2 py-[3px] text-xs font-bold">
    {{ $status }}
</span>
