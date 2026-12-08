<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PanelController extends Controller
{
    /** Manda a cada quien a su panel según su rol. */
    public function __invoke(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        return match (true) {
            $usuario->esAdministrador() => redirect()->route('admin.panel'),
            $usuario->esEmpleador() => redirect()->route('empleador.vacantes.index'),
            default => redirect()->route('vacantes.index'),
        };
    }
}
