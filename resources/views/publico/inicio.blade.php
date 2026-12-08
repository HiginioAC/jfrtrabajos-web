@php
    $periodos = ['hora' => 'hora', 'dia' => 'día', 'semana' => 'semana', 'trabajo' => 'trabajo'];
@endphp
<x-layout>
    {{-- Héroe (prototipo W01) --}}
    <section class="jfr-heroe">
        <div class="jfr-heroe-texto">
            <div class="jfr-sellos">
                <span><span class="jfr-icon" aria-hidden="true">payments</span>Pago claro</span>
                <span><span class="jfr-icon" aria-hidden="true">money_off</span>Sin cobros</span>
                <span><span class="jfr-icon" aria-hidden="true">location_on</span>Hecho en Ocosingo</span>
            </div>
            <h1>Trabajo de aquí, para gente de aquí</h1>
            <p class="jfr-heroe-sub">Albañiles, cocineras, jardineros y más: vacantes de negocios y familias de Ocosingo.</p>

            <form class="jfr-buscador" role="search" action="{{ route('vacantes.index') }}" method="GET">
                <div class="jfr-busca-campo">
                    <label for="heroe-oficio"><span class="jfr-icon" aria-hidden="true">search</span>Oficio o palabra</label>
                    <input id="heroe-oficio" name="q" type="search" placeholder="Albañil, cocinera, jardinero…">
                </div>
                <span class="jfr-busca-sep" aria-hidden="true"></span>
                <div class="jfr-busca-campo">
                    <label for="heroe-zona"><span class="jfr-icon" aria-hidden="true">location_on</span>Zona</label>
                    <select id="heroe-zona" name="zona">
                        <option value="">Todas las zonas</option>
                        @foreach ($zonas as $zona)
                            <option value="{{ $zona->id }}">{{ $zona->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="jfr-btn jfr-btn-principal"><span class="jfr-icon" aria-hidden="true">search</span><span>Buscar</span></button>
            </form>

            <p class="jfr-promesa"><span class="jfr-icon" aria-hidden="true">verified_user</span>Cada vacante dice cuánto se paga y si es por hora, día, semana o trabajo.</p>
        </div>

        <div class="jfr-heroe-foto">
            <img src="{{ asset('img/inicio/heroe.jpg') }}" alt="">
            @if ($destacada)
                <a href="{{ route('vacantes.show', $destacada) }}" class="jfr-heroe-boleta">
                    <b>{{ $destacada->titulo }}</b>
                    <span class="jfr-hb-neg">{{ $destacada->empleador->perfilEmpleador?->nombre_negocio ?: $destacada->empleador->nombre }}, {{ $destacada->zona->nombre }}</span>
                    <span class="jfr-pago">${{ number_format((float) $destacada->pago, 0) }}<span>/ {{ $periodos[$destacada->tipo_pago->value] }}</span></span>
                </a>
            @endif
        </div>
    </section>

    {{-- Busca por oficio --}}
    <section class="jfr-sec">
        <div class="jfr-sec-in">
            <div class="jfr-cab">
                <div>
                    <h2>Busca por oficio</h2>
                    <p>Los oficios con más trabajo en Ocosingo</p>
                </div>
                <a href="{{ route('vacantes.index') }}" class="jfr-btn jfr-btn-texto"><span>Ver todas las vacantes</span><span class="jfr-icon" aria-hidden="true">arrow_forward</span></a>
            </div>
            <div class="jfr-g4">
                @foreach ($destacados as $d)
                    <a href="{{ route('vacantes.index', ['categoria' => $d['categoria']->id]) }}" class="jfr-cat jfr-cat-{{ $d['color'] }}">
                        <img src="{{ asset('img/inicio/'.$d['foto']) }}" alt="">
                        <span class="jfr-icon" aria-hidden="true">{{ $d['categoria']->icono }}</span>
                        <p class="jfr-cat-nombre">{{ $d['categoria']->nombre }}</p>
                        <p class="jfr-cat-cuenta">{{ $d['categoria']->vacantes_count }} {{ $d['categoria']->vacantes_count === 1 ? 'vacante abierta' : 'vacantes abiertas' }}</p>
                    </a>
                @endforeach
            </div>
            @if ($otrosOficios->isNotEmpty())
                <div class="jfr-oficios" aria-label="Otros oficios">
                    @foreach ($otrosOficios as $oficio)
                        <a href="{{ route('vacantes.index', ['categoria' => $oficio->id]) }}" class="jfr-chip">
                            <span class="jfr-icon" aria-hidden="true">{{ $oficio->icono }}</span>{{ $oficio->nombre }} ({{ $oficio->vacantes_count }})
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Vacantes recientes --}}
    <section class="jfr-sec banda">
        <div class="jfr-sec-in">
            <div class="jfr-cab">
                <div>
                    <h2>Vacantes recientes</h2>
                    <p>Publicadas por negocios y familias de Ocosingo</p>
                </div>
                <a href="{{ route('vacantes.index') }}" class="jfr-btn jfr-btn-secundario"><span>Ver todas las vacantes</span><span class="jfr-icon" aria-hidden="true">arrow_forward</span></a>
            </div>
            <div class="jfr-g3">
                @forelse ($recientes as $vacante)
                    <x-tarjeta-vacante :vacante="$vacante" />
                @empty
                    <p class="tarjeta">Todavía no hay vacantes publicadas. Vuelve pronto.</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Llamado para empleadores --}}
    <div class="jfr-sec jfr-cta-envoltura" style="padding-bottom:0">
        <div class="jfr-cta">
            <svg viewBox="0 0 180 120" aria-hidden="true"><path d="M20 110 L90 40 L160 110"/></svg>
            <div>
                <h2>¿Tienes un negocio y necesitas manos?</h2>
                <p>Publica tu vacante gratis y llega a trabajadores de Ocosingo.</p>
            </div>
            <a href="{{ route('empleador.vacantes.create') }}" class="jfr-btn jfr-btn-principal"><span class="jfr-icon" aria-hidden="true">add_circle</span><span>Publicar vacante</span></a>
        </div>
    </div>
</x-layout>
