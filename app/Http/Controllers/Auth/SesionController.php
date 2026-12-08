<?php

namespace App\Http\Controllers\Auth;

use App\Enums\EstadoUsuario;
use App\Http\Controllers\Controller;
use App\Http\Requests\EntrarRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SesionController extends Controller
{
    public function create(): View
    {
        return view('auth.entrar');
    }

    public function store(EntrarRequest $request): RedirectResponse
    {
        $request->autenticar();

        if ($request->user()->estado !== EstadoUsuario::Activo) {
            Auth::logout();

            return back()->withErrors(['email' => 'Tu cuenta no está activa. Escríbenos desde la página de contacto para revisarla.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('panel'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')->with('exito', 'Cerraste sesión.');
    }
}
