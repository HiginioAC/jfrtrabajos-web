@props(['vacante'])
@php
    $perfil = $vacante->empleador->perfilEmpleador;
    $quien = $perfil?->nombre_negocio ?: $vacante->empleador->nombre.' '.$vacante->empleador->apellido_paterno;
@endphp
<article class="group relative flex flex-col rounded-tarjeta border border-linea-suave bg-white p-5 transition hover:-translate-y-0.5 hover:shadow-tarjeta-hover">
    <div class="flex items-start gap-3">
        <span class="grid size-11 shrink-0 place-items-center rounded-full bg-indigo-suave text-indigo">
            <span class="material-symbols-outlined" aria-hidden="true">{{ $vacante->categoria->icono }}</span>
        </span>
        <div class="min-w-0">
            <p class="text-sm font-medium text-indigo">{{ $vacante->categoria->nombre }}</p>
            <h3 class="font-display text-lg leading-tight font-bold text-medianoche">
                <a href="{{ route('vacantes.show', $vacante) }}" class="after:absolute after:inset-0 focus-visible:outline-2 focus-visible:outline-indigo">{{ $vacante->titulo }}</a>
            </h3>
        </div>
    </div>

    <p class="mt-3 line-clamp-2 text-texto">{{ $vacante->descripcion }}</p>

    <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 border-t border-dashed border-linea-suave pt-4 text-sm text-texto">
        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px] text-pizarra" aria-hidden="true">location_on</span>{{ $vacante->zona->nombre }}</span>
        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[18px] text-pizarra" aria-hidden="true">storefront</span>{{ $quien }}</span>
    </div>

    <p class="mt-4 inline-flex self-start rounded-full bg-oro-suave px-3 py-1 font-display font-bold text-medianoche">{{ $vacante->pago_texto }}</p>
</article>
