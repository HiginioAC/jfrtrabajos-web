@props(['vacante'])
@php
    $perfil = $vacante->empleador->perfilEmpleador;
    $quien = $perfil?->nombre_negocio ?: $vacante->empleador->nombre.' '.$vacante->empleador->apellido_paterno;
    $periodo = ['hora' => 'hora', 'dia' => 'día', 'semana' => 'semana', 'trabajo' => 'trabajo'][$vacante->tipo_pago->value];
@endphp
<article class="jfr-boleta">
    <div class="jfr-bol-cabeza">
        <span class="jfr-chip"><span class="jfr-icon" aria-hidden="true">{{ $vacante->categoria->icono }}</span>{{ $vacante->categoria->nombre }}</span>
        <span class="jfr-bol-tiempo">{{ ucfirst($vacante->created_at->diffForHumans()) }}</span>
    </div>
    <div>
        <h3 class="jfr-card-titulo"><a href="{{ route('vacantes.show', $vacante) }}">{{ $vacante->titulo }}</a></h3>
        <span class="jfr-negocio">{{ $quien }}</span>
    </div>
    <ul class="jfr-datos">
        <li><span class="jfr-icon" aria-hidden="true">location_on</span>{{ $vacante->zona->nombre }}</li>
        <li><span class="jfr-icon" aria-hidden="true">group</span>{{ $vacante->puestos }} {{ $vacante->puestos === 1 ? 'puesto' : 'puestos' }}</li>
    </ul>
    <div class="jfr-bol-pie">
        <span class="jfr-pago">${{ number_format((float) $vacante->pago, 0) }}<span>/ {{ $periodo }}</span></span>
        <span class="jfr-flecha" aria-hidden="true">Ver vacante<span class="jfr-icon">arrow_forward</span></span>
    </div>
</article>
