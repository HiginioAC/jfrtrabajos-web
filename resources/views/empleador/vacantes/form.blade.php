@php $editando = $vacante->exists; @endphp
<x-layout :titulo="$editando ? 'Editar vacante' : 'Publicar vacante'">
    <section class="mx-auto max-w-3xl px-4 py-10 md:px-6">
        <a href="{{ route('empleador.vacantes.index') }}" class="inline-flex items-center gap-1 text-indigo hover:underline"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Mis vacantes</a>
        <h1 class="mt-4 font-display text-3xl font-bold text-medianoche">{{ $editando ? 'Editar vacante' : 'Publicar vacante' }}</h1>

        <form method="POST" action="{{ $editando ? route('empleador.vacantes.update', $vacante) : route('empleador.vacantes.store') }}" class="tarjeta mt-6 grid gap-5 md:p-8" novalidate>
            @csrf
            @if ($editando) @method('PUT') @endif

            <div>
                <label for="titulo" class="etiqueta">Título</label>
                <input id="titulo" name="titulo" value="{{ old('titulo', $vacante->titulo) }}" maxlength="80" required class="campo" placeholder="Ej. Albañil para barda">
                <x-error-campo campo="titulo" />
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="categoria_id" class="etiqueta">Oficio</label>
                    <select id="categoria_id" name="categoria_id" required class="campo">
                        <option value="">Elige un oficio</option>
                        @foreach ($categorias as $categoria)
                            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $vacante->categoria_id) == $categoria->id)>{{ $categoria->nombre }}</option>
                        @endforeach
                    </select>
                    <x-error-campo campo="categoria_id" />
                </div>
                <div>
                    <label for="zona_id" class="etiqueta">Zona</label>
                    <select id="zona_id" name="zona_id" required class="campo">
                        <option value="">Elige una zona</option>
                        @foreach ($zonas as $zona)
                            <option value="{{ $zona->id }}" @selected(old('zona_id', $vacante->zona_id) == $zona->id)>{{ $zona->nombre }}</option>
                        @endforeach
                    </select>
                    <x-error-campo campo="zona_id" />
                </div>
            </div>

            <div>
                <label for="descripcion" class="etiqueta">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="5" required class="campo" placeholder="¿Qué hay que hacer? ¿Dónde y en qué horario?">{{ old('descripcion', $vacante->descripcion) }}</textarea>
                <x-error-campo campo="descripcion" />
            </div>

            <div>
                <label for="requisitos" class="etiqueta">Requisitos <span class="font-normal text-indigo">(opcional)</span></label>
                <input id="requisitos" name="requisitos" value="{{ old('requisitos', $vacante->requisitos) }}" maxlength="300" class="campo">
                <x-error-campo campo="requisitos" />
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label for="pago" class="etiqueta">Pago (MXN)</label>
                    <input id="pago" name="pago" type="number" step="0.01" min="1" value="{{ old('pago', $vacante->pago) }}" required class="campo">
                    <x-error-campo campo="pago" />
                </div>
                <div>
                    <label for="tipo_pago" class="etiqueta">Se paga</label>
                    <select id="tipo_pago" name="tipo_pago" required class="campo">
                        @foreach ($tiposPago as $tipo)
                            <option value="{{ $tipo->value }}" @selected(old('tipo_pago', $vacante->tipo_pago?->value) === $tipo->value)>{{ ucfirst($tipo->etiqueta()) }}</option>
                        @endforeach
                    </select>
                    <x-error-campo campo="tipo_pago" />
                </div>
                <div>
                    <label for="puestos" class="etiqueta">Puestos</label>
                    <input id="puestos" name="puestos" type="number" min="1" max="20" value="{{ old('puestos', $vacante->puestos) }}" required class="campo">
                    <x-error-campo campo="puestos" />
                </div>
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div>
                    <label for="vigente_hasta" class="etiqueta">Vigente hasta <span class="font-normal text-indigo">(opcional)</span></label>
                    <input id="vigente_hasta" name="vigente_hasta" type="date" min="{{ today()->toDateString() }}" value="{{ old('vigente_hasta', $vacante->vigente_hasta?->toDateString()) }}" class="campo">
                    <x-error-campo campo="vigente_hasta" />
                </div>
                @if ($editando)
                    <div>
                        <label for="estado" class="etiqueta">Estado</label>
                        <select id="estado" name="estado" class="campo">
                            @foreach ($estados as $estado)
                                <option value="{{ $estado->value }}" @selected(old('estado', $vacante->estado->value) === $estado->value)>{{ $estado->etiqueta() }}</option>
                            @endforeach
                        </select>
                        <x-error-campo campo="estado" />
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <button class="btn-primario"><span class="material-symbols-outlined" aria-hidden="true">{{ $editando ? 'save' : 'publish' }}</span> {{ $editando ? 'Guardar cambios' : 'Publicar vacante' }}</button>
                <a href="{{ route('empleador.vacantes.index') }}" class="btn-secundario">Cancelar</a>
            </div>
        </form>
    </section>
</x-layout>
