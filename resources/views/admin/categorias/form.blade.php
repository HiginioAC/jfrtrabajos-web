@php $editando = $categoria->exists; @endphp
<x-layout :titulo="$editando ? 'Editar oficio' : 'Agregar oficio'">
    <section class="mx-auto max-w-2xl px-4 py-10 md:px-6">
        <a href="{{ route('admin.categorias.index') }}" class="inline-flex items-center gap-1 text-indigo hover:underline"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Oficios</a>
        <h1 class="mt-4 font-display text-3xl font-bold text-medianoche">{{ $editando ? 'Editar oficio' : 'Agregar oficio' }}</h1>

        <form method="POST" action="{{ $editando ? route('admin.categorias.update', $categoria) : route('admin.categorias.store') }}" class="tarjeta mt-6 grid gap-5 md:p-8" novalidate>
            @csrf
            @if ($editando) @method('PUT') @endif
            <div>
                <label for="nombre" class="etiqueta">Nombre</label>
                <input id="nombre" name="nombre" value="{{ old('nombre', $categoria->nombre) }}" maxlength="60" required class="campo">
                <x-error-campo campo="nombre" />
            </div>
            <div>
                <label for="descripcion" class="etiqueta">Descripción <span class="font-normal text-indigo">(opcional)</span></label>
                <input id="descripcion" name="descripcion" value="{{ old('descripcion', $categoria->descripcion) }}" maxlength="200" class="campo">
                <x-error-campo campo="descripcion" />
            </div>
            <div>
                <label for="icono" class="etiqueta">Ícono</label>
                <input id="icono" name="icono" value="{{ old('icono', $categoria->icono ?? 'work') }}" maxlength="40" required class="campo" aria-describedby="icono-ayuda">
                <p id="icono-ayuda" class="mt-1 text-sm text-indigo">Nombre de un ícono de Material Symbols, por ejemplo <code>carpenter</code> o <code>plumbing</code>.</p>
                <x-error-campo campo="icono" />
            </div>
            <label class="flex items-center gap-2"><input type="hidden" name="activa" value="0"><input type="checkbox" name="activa" value="1" class="size-5 accent-indigo" @checked(old('activa', $categoria->activa))> Activo (se muestra en el sitio)</label>
            <div class="flex flex-wrap gap-3">
                <button class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">save</span> Guardar</button>
                <a href="{{ route('admin.categorias.index') }}" class="btn-secundario">Cancelar</a>
            </div>
        </form>
    </section>
</x-layout>
