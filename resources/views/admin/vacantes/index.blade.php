<x-layout titulo="Moderar vacantes">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <h1 class="font-display text-3xl font-bold text-medianoche md:text-4xl">Vacantes</h1>
        <x-admin-menu />

        <form method="GET" class="tarjeta mt-6 grid gap-4 md:grid-cols-[2fr_1fr_auto] md:items-end">
            <div>
                <label for="q" class="etiqueta">Buscar</label>
                <input id="q" name="q" value="{{ $filtros['q'] ?? '' }}" class="campo">
            </div>
            <div>
                <label for="estado" class="etiqueta">Estado</label>
                <select id="estado" name="estado" class="campo">
                    <option value="">Todos</option>
                    @foreach ($estados as $estado)
                        <option value="{{ $estado->value }}" @selected(($filtros['estado'] ?? null) === $estado->value)>{{ $estado->etiqueta() }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">filter_list</span> Filtrar</button>
        </form>

        <div class="mt-6 grid gap-4">
            @forelse ($vacantes as $vacante)
                <article class="tarjeta grid gap-4 md:grid-cols-[2fr_1fr_auto] md:items-center">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-insignia :estado="$vacante->estado" />
                            <span class="text-sm text-indigo">{{ $vacante->categoria->nombre }} · {{ $vacante->zona->nombre }}</span>
                        </div>
                        <p class="mt-2 font-display text-lg font-bold text-medianoche">{{ $vacante->titulo }}</p>
                        <p class="text-sm">{{ $vacante->empleador->nombre_completo }} · {{ $vacante->created_at->format('d/m/Y') }} · {{ $vacante->pago_texto }}</p>
                        @if ($vacante->motivo_suspension)
                            <p class="mt-1 text-sm text-error">Motivo: {{ $vacante->motivo_suspension }}</p>
                        @endif
                    </div>
                    <div class="md:col-span-2">
                        @if ($vacante->estado === \App\Enums\EstadoVacante::Suspendida)
                            <form method="POST" action="{{ route('admin.vacantes.reactivar', $vacante) }}" class="flex justify-end">
                                @csrf @method('PATCH')
                                <button class="btn-secundario"><span class="material-symbols-outlined" aria-hidden="true">restart_alt</span> Reactivar</button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.vacantes.suspender', $vacante) }}" class="flex flex-col gap-2 sm:flex-row sm:items-start md:justify-end">
                                @csrf @method('PATCH')
                                <label for="motivo-{{ $vacante->id }}" class="sr-only">Motivo de suspensión</label>
                                <input id="motivo-{{ $vacante->id }}" name="motivo_suspension" maxlength="255" required placeholder="Motivo de suspensión" class="campo sm:w-64">
                                <button class="btn-peligro"><span class="material-symbols-outlined" aria-hidden="true">block</span> Suspender</button>
                            </form>
                        @endif
                    </div>
                </article>
            @empty
                <p class="tarjeta">No hay vacantes con esos filtros.</p>
            @endforelse
        </div>
        @error('motivo_suspension')<p class="mt-4 text-error">{{ $message }}</p>@enderror
        <div class="mt-6">{{ $vacantes->links() }}</div>
    </section>
</x-layout>
