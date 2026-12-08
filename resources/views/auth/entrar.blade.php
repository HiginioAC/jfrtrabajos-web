<x-layout titulo="Entrar">
    <section class="mx-auto max-w-md px-4 py-14">
        <div class="tarjeta md:p-8">
            <h1 class="font-display text-3xl font-bold text-medianoche">Entrar</h1>
            <p class="mt-1 text-indigo">Para empleadores y administradores.</p>

            <form method="POST" action="{{ route('entrar') }}" class="mt-6 grid gap-4">
                @csrf
                <div>
                    <label for="email" class="etiqueta">Correo</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="campo" @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email')<p id="email-error" class="mt-1 flex items-center gap-1 text-error"><span class="material-symbols-outlined text-[18px]" aria-hidden="true">error</span>{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="password" class="etiqueta">Contraseña</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="campo">
                    @error('password')<p class="mt-1 text-error">{{ $message }}</p>@enderror
                </div>
                <label class="flex items-center gap-2"><input type="checkbox" name="recordarme" value="1" class="size-5 accent-indigo"> Mantener la sesión abierta</label>
                <button class="btn-primario w-full"><span class="material-symbols-outlined" aria-hidden="true">login</span> Entrar</button>
            </form>
        </div>
    </section>
</x-layout>
