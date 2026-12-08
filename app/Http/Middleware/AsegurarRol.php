<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Uso en rutas: ->middleware('rol:administrador') o 'rol:empleador'. */
class AsegurarRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        abort_unless($usuario && in_array($usuario->rol->value, $roles, true), 403, 'No tienes permiso para entrar a esta sección.');

        return $next($request);
    }
}
