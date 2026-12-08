<x-layout titulo="Zonas">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h1 class="font-display text-3xl font-bold text-medianoche md:text-4xl">Zonas</h1>
            <a href="{{ route('admin.zonas.create') }}" class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">add</span> Agregar zona</a>
        </div>
        <x-admin-menu />

        <div class="mt-6 overflow-x-auto rounded-tarjeta border border-linea-suave bg-white">
            <table class="w-full min-w-[560px] text-left">
                <thead class="bg-crema text-sm text-medianoche"><tr><th class="px-4 py-3">Zona</th><th class="px-4 py-3">Vacantes</th><th class="px-4 py-3">Estado</th><th class="px-4 py-3"><span class="sr-only">Acciones</span></th></tr></thead>
                <tbody class="divide-y divide-linea-suave">
                    @foreach ($zonas as $zona)
                        <tr>
                            <td class="px-4 py-3 font-medium text-medianoche">{{ $zona->nombre }}</td>
                            <td class="px-4 py-3">{{ $zona->vacantes_count }}</td>
                            <td class="px-4 py-3">
                                <span @class(['inline-flex items-center gap-1 rounded-full px-3 py-1 text-sm font-medium', 'bg-exito-fondo text-exito' => $zona->activa, 'bg-neutro-fondo text-neutro' => ! $zona->activa])>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $zona->activa ? 'check_circle' : 'pause_circle' }}</span>{{ $zona->activa ? 'Activa' : 'Inactiva' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.zonas.edit', $zona) }}" class="btn-secundario"><span class="material-symbols-outlined" aria-hidden="true">edit</span> Editar</a>
                                    <form method="POST" action="{{ route('admin.zonas.destroy', $zona) }}">
                                        @csrf @method('DELETE')
                                        <button class="{{ $zona->activa ? 'btn-peligro' : 'btn-secundario' }}">{{ $zona->activa ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $zonas->links() }}</div>
    </section>
</x-layout>
