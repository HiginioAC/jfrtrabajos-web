@php $editando = $zona->exists; @endphp
<x-layout :titulo="$editando ? 'Editar zona' : 'Agregar zona'">
    <section class="mx-auto max-w-2xl px-4 py-10 md:px-6">
        <a href="{{ route('admin.zonas.index') }}" class="inline-flex items-center gap-1 text-indigo hover:underline"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Zonas</a>
        <h1 class="mt-4 font-display text-3xl font-bold text-medianoche">{{ $editando ? 'Editar zona' : 'Agregar zona' }}</h1>

        <form method="POST" action="{{ $editando ? route('admin.zonas.update', $zona) : route('admin.zonas.store') }}" class="tarjeta mt-6 grid gap-5 md:p-8" novalidate>
            @csrf
            @if ($editando) @method('PUT') @endif
            <div>
                <label for="nombre" class="etiqueta">Nombre</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $zona->nombre) }}" maxlength="80" required class="campo" placeholder="Ej. Barrio San Sebastián">
                <x-error-campo campo="nombre" />
            </div>
            <label class="flex items-center gap-2"><input type="hidden" name="activa" value="0"><input type="checkbox" name="activa" value="1" class="size-5 accent-indigo" @checked(old('activa', $zona->activa))> Activa (se muestra en el sitio)</label>
            <div class="flex flex-wrap gap-3">
                <button class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">save</span> Guardar</button>
                <a href="{{ route('admin.zonas.index') }}" class="btn-secundario">Cancelar</a>
            </div>
        </form>
    </section>
</x-layout>
