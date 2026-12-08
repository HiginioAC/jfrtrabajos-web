<x-layout titulo="Vacantes">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <h1 class="font-display text-3xl font-bold text-medianoche md:text-4xl">Vacantes</h1>
        <p class="mt-2 text-indigo">{{ $vacantes->total() }} {{ $vacantes->total() === 1 ? 'vacante abierta' : 'vacantes abiertas' }}</p>

        <form method="GET" action="{{ route('vacantes.index') }}" class="tarjeta mt-6 grid gap-4 md:grid-cols-[2fr_1fr_1fr_auto] md:items-end" role="search">
            <div>
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" name="q" type="search" value="{{ $filtros['q'] ?? '' }}" placeholder="Ej. pintor, cocina" class="campo">
            </div>
            <div>
                <label for="categoria" class="etiqueta">Oficio</label>
                <select id="categoria" name="categoria" class="campo">
                    <option value="">Todos</option>
                    @foreach ($categorias as $categoria)
                        <option value="{{ $categoria->id }}" @selected(($filtros['categoria'] ?? null) == $categoria->id)>{{ $categoria->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="zona" class="etiqueta">Zona</label>
                <select id="zona" name="zona" class="campo">
                    <option value="">Todas</option>
                    @foreach ($zonas as $zona)
                        <option value="{{ $zona->id }}" @selected(($filtros['zona'] ?? null) == $zona->id)>{{ $zona->nombre }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">search</span> Buscar</button>
                @if (array_filter($filtros))
                    <a href="{{ route('vacantes.index') }}" class="btn-secundario">Limpiar</a>
                @endif
            </div>
        </form>

        <div class="mt-8 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($vacantes as $vacante)
                <x-tarjeta-vacante :vacante="$vacante" />
            @empty
                <div class="tarjeta md:col-span-2 lg:col-span-3">
                    @if (array_filter($filtros))
                        <p class="font-medium text-medianoche">No encontramos vacantes con esos filtros.</p>
                        <p class="mt-1">Prueba con otra palabra o quita algún filtro.</p>
                    @else
                        <p class="font-medium text-medianoche">Todavía no hay vacantes abiertas.</p>
                        <p class="mt-1">Vuelve pronto: los negocios de Ocosingo publican seguido.</p>
                    @endif
                </div>
            @endforelse
        </div>

        <div class="mt-8">{{ $vacantes->links() }}</div>
    </section>
</x-layout>
