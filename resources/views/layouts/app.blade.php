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

    <header class="bg-medianoche text-crema">
        <nav class="mx-auto flex max-w-[1280px] flex-wrap items-center justify-between gap-3 px-4 py-3 md:px-6" aria-label="Principal">
            <a href="{{ route('inicio') }}" class="flex items-center gap-2 font-display text-xl font-extrabold">
                <img src="{{ asset('favicon.svg') }}" alt="" class="size-9">
                JFRTrabajos
            </a>
            <div class="flex flex-wrap items-center gap-1 md:gap-2">
                <a href="{{ route('vacantes.index') }}" class="rounded-boton px-3 py-2 hover:bg-white/10 {{ request()->routeIs('vacantes.*') ? 'text-oro' : '' }}">Vacantes</a>
                @auth
                    @if (auth()->user()->esEmpleador())
                        <a href="{{ route('empleador.vacantes.index') }}" class="rounded-boton px-3 py-2 hover:bg-white/10 {{ request()->routeIs('empleador.*') ? 'text-oro' : '' }}">Mis vacantes</a>
                    @endif
                    @if (auth()->user()->esAdministrador())
                        <a href="{{ route('admin.panel') }}" class="rounded-boton px-3 py-2 hover:bg-white/10 {{ request()->routeIs('admin.*') ? 'text-oro' : '' }}">Administración</a>
                    @endif
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button class="inline-flex items-center gap-1 rounded-boton px-3 py-2 hover:bg-white/10" title="Cerrar sesión de {{ auth()->user()->nombre }}">
                            <span class="material-symbols-outlined" aria-hidden="true">logout</span> Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('entrar') }}" class="inline-flex min-h-[44px] items-center gap-1 rounded-boton bg-oro px-4 font-medium text-medianoche">
                        <span class="material-symbols-outlined" aria-hidden="true">login</span> Entrar
                    </a>
                @endauth
            </div>
        </nav>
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

    <footer class="mt-16 bg-medianoche-profundo text-crema">
        <div class="mx-auto flex max-w-[1280px] flex-col gap-2 px-4 py-8 text-sm md:flex-row md:items-center md:justify-between md:px-6">
            <p><strong class="font-display text-oro">JFRTrabajos</strong> · Justo, Fácil y Rápido. Trabajos de oficio en Ocosingo, Chiapas.</p>
            <p>Proyecto integrador · Universidad Tecnológica de la Selva · {{ now()->year }}</p>
        </div>
    </footer>
</body>
</html>
