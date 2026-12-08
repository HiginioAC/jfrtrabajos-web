@php
    $perfil = $vacante->empleador->perfilEmpleador;
    $quien = $perfil?->nombre_negocio ?: $vacante->empleador->nombre.' '.$vacante->empleador->apellido_paterno;
@endphp
<x-layout :titulo="$vacante->titulo">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <a href="{{ route('vacantes.index') }}" class="inline-flex items-center gap-1 text-indigo hover:underline"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Volver a vacantes</a>

        <div class="mt-6 grid gap-6 lg:grid-cols-[2fr_1fr]">
            <article class="tarjeta md:p-8">
                <div class="flex flex-wrap items-center gap-3">
                    <span class="inline-flex items-center gap-1 rounded-full bg-indigo-suave px-3 py-1 text-sm font-medium text-indigo">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $vacante->categoria->icono }}</span>{{ $vacante->categoria->nombre }}
                    </span>
                    <x-insignia :estado="$vacante->estado" />
                </div>
                <h1 class="mt-4 font-display text-3xl font-bold text-medianoche md:text-4xl">{{ $vacante->titulo }}</h1>

                <h2 class="mt-8 font-display text-xl font-bold text-medianoche">Descripción</h2>
                <p class="mt-2 whitespace-pre-line">{{ $vacante->descripcion }}</p>

                @if ($vacante->requisitos)
                    <h2 class="mt-6 font-display text-xl font-bold text-medianoche">Requisitos</h2>
                    <p class="mt-2">{{ $vacante->requisitos }}</p>
                @endif
            </article>

            <aside class="flex flex-col gap-4">
                <div class="rounded-tarjeta border-2 border-medianoche bg-oro-suave p-6 shadow-sello">
                    <p class="text-sm text-medianoche">Pago</p>
                    <p class="font-display text-3xl font-extrabold text-medianoche">${{ number_format((float) $vacante->pago, 2) }}</p>
                    <p class="text-medianoche">{{ $vacante->tipo_pago->etiqueta() }}</p>
                </div>
                <dl class="tarjeta grid gap-3">
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-pizarra" aria-hidden="true">storefront</span><dt class="sr-only">Publica</dt><dd>{{ $quien }}</dd></div>
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-pizarra" aria-hidden="true">location_on</span><dt class="sr-only">Zona</dt><dd>{{ $vacante->zona->nombre }}</dd></div>
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-pizarra" aria-hidden="true">group</span><dt class="sr-only">Puestos</dt><dd>{{ $vacante->puestos }} {{ $vacante->puestos === 1 ? 'puesto' : 'puestos' }}</dd></div>
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-pizarra" aria-hidden="true">event</span><dt class="sr-only">Vigencia</dt><dd>{{ $vacante->vigente_hasta ? 'Vigente hasta el '.$vacante->vigente_hasta->format('d/m/Y') : 'Sin fecha límite' }}</dd></div>
                    <div class="flex items-center gap-2"><span class="material-symbols-outlined text-pizarra" aria-hidden="true">schedule</span><dt class="sr-only">Publicada</dt><dd>Publicada el {{ $vacante->created_at->format('d/m/Y') }}</dd></div>
                </dl>
                <p class="rounded-tarjeta bg-indigo-suave p-4 text-sm text-medianoche">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">smartphone</span>
                    Las postulaciones se harán desde la app de JFRTrabajos (en desarrollo).
                </p>
            </aside>
        </div>

        @if ($parecidas->isNotEmpty())
            <h2 class="titulo-seccion mt-12">Más vacantes de {{ $vacante->categoria->nombre }}</h2>
            <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($parecidas as $otra)
                    <x-tarjeta-vacante :vacante="$otra" />
                @endforeach
            </div>
        @endif
    </section>
</x-layout>
