@props(['estado'])
@php
    $tonos = [
        'exito' => 'bg-exito-fondo text-exito',
        'error' => 'bg-error-fondo text-error',
        'pendiente' => 'bg-pendiente-fondo text-pendiente',
        'neutro' => 'bg-neutro-fondo text-neutro',
    ];
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-3 py-1 text-sm font-medium '.$tonos[$estado->tono()]]) }}>
    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $estado->icono() }}</span>
    {{ $estado->etiqueta() }}
</span>
