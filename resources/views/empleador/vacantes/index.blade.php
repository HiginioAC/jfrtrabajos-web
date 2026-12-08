<x-layout titulo="Mis vacantes">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold text-medianoche md:text-4xl">Mis vacantes</h1>
                <p class="mt-1 text-indigo">Hola, {{ auth()->user()->nombre }}. Aquí publicas y administras tus vacantes.</p>
            </div>
            <a href="{{ route('empleador.vacantes.create') }}" class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">add</span> Publicar vacante</a>
        </div>

        <div class="mt-8 overflow-x-auto rounded-tarjeta border border-linea-suave bg-white">
            <table class="w-full min-w-[720px] text-left">
                <thead class="bg-crema text-sm text-medianoche">
                    <tr>
                        <th class="px-4 py-3">Vacante</th>
                        <th class="px-4 py-3">Zona</th>
                        <th class="px-4 py-3">Pago</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-linea-suave">
                    @forelse ($vacantes as $vacante)
                        <tr>
                            <td class="px-4 py-3">
                                <p class="font-medium text-medianoche">{{ $vacante->titulo }}</p>
                                <p class="text-sm text-indigo">{{ $vacante->categoria->nombre }} · {{ $vacante->created_at->format('d/m/Y') }}</p>
                                @if ($vacante->motivo_suspension)
                                    <p class="text-sm text-error">Motivo de suspensión: {{ $vacante->motivo_suspension }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $vacante->zona->nombre }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $vacante->pago_texto }}</td>
                            <td class="px-4 py-3"><x-insignia :estado="$vacante->estado" /></td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    @if ($vacante->estado !== \App\Enums\EstadoVacante::Suspendida)
                                        <a href="{{ route('empleador.vacantes.edit', $vacante) }}" class="btn-secundario"><span class="material-symbols-outlined" aria-hidden="true">edit</span> Editar</a>
                                    @endif
                                    <form method="POST" action="{{ route('empleador.vacantes.destroy', $vacante) }}" onsubmit="return confirm('¿Borrar la vacante «{{ addslashes($vacante->titulo) }}»? Ya no se mostrará en el sitio.')">
                                        @csrf @method('DELETE')
                                        <button class="btn-peligro"><span class="material-symbols-outlined" aria-hidden="true">delete</span> Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center">Todavía no publicas vacantes. Usa el botón «Publicar vacante».</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $vacantes->links() }}</div>
    </section>
</x-layout>
