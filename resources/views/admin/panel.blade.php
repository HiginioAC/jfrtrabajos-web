<x-layout titulo="Administración">
    <section class="mx-auto max-w-[1280px] px-4 py-10 md:px-6">
        <h1 class="font-display text-3xl font-bold text-medianoche md:text-4xl">Panel del administrador</h1>
        <x-admin-menu />

        <div class="mt-8 grid grid-cols-2 gap-4 md:grid-cols-5">
            @foreach ($conteos as [$texto, $valor, $icono])
                <div class="tarjeta">
                    <span class="material-symbols-outlined text-indigo" aria-hidden="true">{{ $icono }}</span>
                    <p class="mt-2 font-display text-4xl font-extrabold text-medianoche">{{ $valor }}</p>
                    <p class="text-sm">{{ $texto }}</p>
                </div>
            @endforeach
        </div>

        <h2 class="titulo-seccion mt-10">Últimas vacantes publicadas</h2>
        <div class="mt-4 overflow-x-auto rounded-tarjeta border border-linea-suave bg-white">
            <table class="w-full min-w-[640px] text-left">
                <thead class="bg-crema text-sm text-medianoche"><tr><th class="px-4 py-3">Vacante</th><th class="px-4 py-3">Empleador</th><th class="px-4 py-3">Fecha</th><th class="px-4 py-3">Estado</th></tr></thead>
                <tbody class="divide-y divide-linea-suave">
                    @foreach ($ultimas as $vacante)
                        <tr>
                            <td class="px-4 py-3"><p class="font-medium text-medianoche">{{ $vacante->titulo }}</p><p class="text-sm text-indigo">{{ $vacante->categoria->nombre }}</p></td>
                            <td class="px-4 py-3">{{ $vacante->empleador->nombre_completo }}</td>
                            <td class="px-4 py-3">{{ $vacante->created_at->format('d/m/Y') }}</td>
                            <td class="px-4 py-3"><x-insignia :estado="$vacante->estado" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</x-layout>
