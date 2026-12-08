<x-layout>
    <section class="bg-medianoche-profundo text-crema">
        <div class="mx-auto grid max-w-[1280px] gap-10 px-4 py-14 md:px-6 md:py-20 lg:grid-cols-[1.3fr_1fr] lg:items-center">
            <div>
                <p class="mb-4 inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-sm">
                    <span class="material-symbols-outlined text-[18px] text-oro" aria-hidden="true">location_on</span> Ocosingo, Chiapas
                </p>
                <h1 class="font-display text-[40px] leading-[0.98] font-extrabold tracking-tight md:text-[60px]">Trabajo cerca de ti, sin vueltas</h1>
                <p class="mt-5 max-w-xl text-lg text-crema/90">Albañiles, cocineras, plomeros, jardineros y más: encuentra trabajos de oficio publicados por negocios y familias de Ocosingo.</p>

                <form action="{{ route('vacantes.index') }}" method="GET" class="mt-8 flex flex-col gap-3 rounded-tarjeta bg-white p-3 shadow-flotante sm:flex-row" role="search">
                    <label for="q" class="sr-only">¿Qué trabajo buscas?</label>
                    <input id="q" name="q" type="search" placeholder="Ej. albañil, limpieza, cocina" class="campo flex-1 border-0">
                    <label for="zona" class="sr-only">Zona</label>
                    <select id="zona" name="zona" class="campo sm:w-52">
                        <option value="">Todas las zonas</option>
                        @foreach ($zonas as $zona)
                            <option value="{{ $zona->id }}">{{ $zona->nombre }}</option>
                        @endforeach
                    </select>
                    <button class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">search</span> Buscar</button>
                </form>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="rounded-tarjeta bg-white/5 p-6 ring-1 ring-white/10">
                    <p class="font-display text-5xl font-extrabold text-oro">{{ $totalAbiertas }}</p>
                    <p class="mt-1">vacantes abiertas</p>
                </div>
                <div class="rounded-tarjeta bg-white/5 p-6 ring-1 ring-white/10">
                    <p class="font-display text-5xl font-extrabold text-oro">{{ $categorias->count() }}</p>
                    <p class="mt-1">oficios</p>
                </div>
                <div class="col-span-2 rounded-tarjeta bg-white/5 p-6 ring-1 ring-white/10">
                    <p class="flex items-center gap-2 font-display text-lg font-bold"><span class="material-symbols-outlined text-oro" aria-hidden="true">verified_user</span> Pago claro desde el inicio</p>
                    <p class="mt-1 text-crema/90">Cada vacante dice cuánto se paga y si es por hora, día, semana o trabajo.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-[1280px] px-4 py-12 md:px-6">
        <h2 class="titulo-seccion">Busca por oficio</h2>
        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categorias as $categoria)
                <a href="{{ route('vacantes.index', ['categoria' => $categoria->id]) }}" class="flex flex-col items-center gap-2 rounded-tarjeta border border-linea-suave bg-white p-4 text-center transition hover:-translate-y-0.5 hover:shadow-tarjeta-hover">
                    <span class="grid size-11 place-items-center rounded-full bg-indigo-suave text-indigo"><span class="material-symbols-outlined" aria-hidden="true">{{ $categoria->icono }}</span></span>
                    <span class="font-medium text-medianoche">{{ $categoria->nombre }}</span>
                    <span class="text-sm text-indigo">{{ $categoria->vacantes_count }} {{ $categoria->vacantes_count === 1 ? 'vacante' : 'vacantes' }}</span>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mx-auto max-w-[1280px] px-4 md:px-6">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <h2 class="titulo-seccion">Vacantes recientes</h2>
            <a href="{{ route('vacantes.index') }}" class="btn-secundario">Ver todas <span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></a>
        </div>
        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($recientes as $vacante)
                <x-tarjeta-vacante :vacante="$vacante" />
            @empty
                <p class="tarjeta md:col-span-3">Todavía no hay vacantes publicadas. Vuelve pronto.</p>
            @endforelse
        </div>
    </section>
</x-layout>
