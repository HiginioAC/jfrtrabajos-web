@php
    $enlaces = [
        ['admin.panel', 'Resumen', 'dashboard', 'admin.panel'],
        ['admin.vacantes.index', 'Vacantes', 'work', 'admin.vacantes.*'],
        ['admin.categorias.index', 'Oficios', 'construction', 'admin.categorias.*'],
        ['admin.zonas.index', 'Zonas', 'location_on', 'admin.zonas.*'],
    ];
@endphp
<nav class="mt-6 flex flex-wrap gap-2" aria-label="Administración">
    @foreach ($enlaces as [$ruta, $texto, $icono, $patron])
        <a href="{{ route($ruta) }}" @class([
            'inline-flex min-h-[44px] items-center gap-1 rounded-full px-4 font-medium',
            'bg-medianoche text-crema' => request()->routeIs($patron),
            'bg-white text-indigo ring-1 ring-linea-suave hover:bg-indigo-suave' => ! request()->routeIs($patron),
        ]) @if (request()->routeIs($patron)) aria-current="page" @endif>
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $icono }}</span>{{ $texto }}
        </a>
    @endforeach
</nav>
