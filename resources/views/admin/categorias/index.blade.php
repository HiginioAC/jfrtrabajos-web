<x-layout titulo="Oficios">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h1 class="font-display text-3xl font-bold text-medianoche md:text-4xl">Oficios</h1>
            <a href="{{ route('admin.categorias.create') }}" class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">add</span> Agregar oficio</a>
        </div>
        <x-admin-menu />

        <div class="mt-6 overflow-x-auto rounded-tarjeta border border-linea-suave bg-white">
            <table class="w-full min-w-[640px] text-left">
                <thead class="bg-crema text-sm text-medianoche"><tr><th class="px-4 py-3">Oficio</th><th class="px-4 py-3">Vacantes</th><th class="px-4 py-3">Estado</th><th class="px-4 py-3"><span class="sr-only">Acciones</span></th></tr></thead>
                <tbody class="divide-y divide-linea-suave">
                    @foreach ($categorias as $categoria)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <span class="grid size-10 place-items-center rounded-full bg-indigo-suave text-indigo"><span class="material-symbols-outlined" aria-hidden="true">{{ $categoria->icono }}</span></span>
                                    <div><p class="font-medium text-medianoche">{{ $categoria->nombre }}</p><p class="text-sm text-indigo">{{ $categoria->descripcion }}</p></div>
                                </div>
                            </td>
                            <td class="px-4 py-3">{{ $categoria->vacantes_count }}</td>
                            <td class="px-4 py-3">
                                <span @class(['inline-flex items-center gap-1 rounded-full px-3 py-1 text-sm font-medium', 'bg-exito-fondo text-exito' => $categoria->activa, 'bg-neutro-fondo text-neutro' => ! $categoria->activa])>
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">{{ $categoria->activa ? 'check_circle' : 'pause_circle' }}</span>{{ $categoria->activa ? 'Activo' : 'Inactivo' }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn-secundario"><span class="material-symbols-outlined" aria-hidden="true">edit</span> Editar</a>
                                    <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}">
                                        @csrf @method('DELETE')
                                        <button class="{{ $categoria->activa ? 'btn-peligro' : 'btn-secundario' }}">{{ $categoria->activa ? 'Desactivar' : 'Activar' }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $categorias->links() }}</div>
    </section>
</x-layout>
