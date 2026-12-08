<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ isset($titulo) ? $titulo.' · ' : '' }}JFRTrabajos</title>
    <meta name="description" content="Trabajos de oficio cerca de ti en Ocosingo, Chiapas.">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=block">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-crema-claro font-sans text-texto antialiased">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-boton focus:bg-oro focus:px-4 focus:py-2 focus:text-medianoche">Saltar al contenido</a>

    @if (config('jfr.aviso_demo'))
        <div class="bg-oro-suave px-4 py-2 text-center text-sm text-medianoche">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span>
            Sitio de demostración de un proyecto escolar. Las vacantes, negocios y personas son datos de prueba.
        </div>
    @endif

    <header>
        <div class="jfr-nav">
            <a href="{{ route('inicio') }}" class="jfr-nav-logo" aria-label="JFR Trabajos, ir al inicio">
                <img src="{{ asset('favicon.svg') }}" alt="">
                <span>JFR <b>Trabajos</b></span>
            </a>
            <nav aria-label="Principal">
                <ul>
                    <li><a href="{{ route('inicio') }}" class="jfr-nav-link" @if (request()->routeIs('inicio')) aria-current="page" @endif>Inicio</a></li>
                    <li><a href="{{ route('vacantes.index') }}" class="jfr-nav-link" @if (request()->routeIs('vacantes.*')) aria-current="page" @endif>Vacantes</a></li>
                    @auth
                        @if (auth()->user()->esEmpleador())
                            <li><a href="{{ route('empleador.vacantes.index') }}" class="jfr-nav-link" @if (request()->routeIs('empleador.*')) aria-current="page" @endif>Mis vacantes</a></li>
                        @endif
                        @if (auth()->user()->esAdministrador())
                            <li><a href="{{ route('admin.panel') }}" class="jfr-nav-link" @if (request()->routeIs('admin.*')) aria-current="page" @endif>Administración</a></li>
                        @endif
                    @endauth
                </ul>
            </nav>
            <div class="jfr-nav-acciones">
                @auth
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button class="jfr-btn jfr-btn-secundario jfr-en-oscuro" title="Cerrar sesión de {{ auth()->user()->nombre }}">
                            <span class="jfr-icon" aria-hidden="true">logout</span><span>Salir</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('entrar') }}" class="jfr-btn jfr-btn-principal jfr-en-oscuro"><span class="jfr-icon" aria-hidden="true">login</span><span>Entrar</span></a>
                @endauth
            </div>
        </div>
    </header>

    <main id="contenido" class="flex-1">
        @if (session('exito'))
            <div class="mx-auto mt-6 max-w-[1280px] px-4 md:px-6">
                <div class="flex items-center gap-2 rounded-tarjeta bg-exito-fondo px-4 py-3 text-exito" role="status">
                    <span class="material-symbols-outlined" aria-hidden="true">check_circle</span>
                    {{ session('exito') }}
                </div>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="jfr-pie {{ request()->routeIs('inicio') ? '' : 'mt-16' }}">
        <div class="jfr-pie-in">
            <div>
                <a href="{{ route('inicio') }}" class="jfr-nav-logo" aria-label="JFR Trabajos, ir al inicio">
                    <img src="{{ asset('favicon.svg') }}" alt="" style="height:36px;width:36px">
                    <span>JFR <b>Trabajos</b></span>
                </a>
                <p>Justo, fácil y rápido: trabajo cerca de ti en Ocosingo, Chiapas.</p>
            </div>
            <div>
                <h3>Plataforma</h3>
                <ul>
                    <li><a href="{{ route('vacantes.index') }}">Vacantes</a></li>
                    <li><a href="{{ route('empleador.vacantes.create') }}">Publicar vacante</a></li>
                    <li><a href="{{ route('entrar') }}">Entrar</a></li>
                </ul>
            </div>
            <div>
                <h3>Proyecto</h3>
                <ul>
                    <li>Proyecto integrador</li>
                    <li>Universidad Tecnológica de la Selva</li>
                    <li>&copy; {{ now()->year }}</li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
