<?php

namespace App\Http\Controllers\Web;

use App\Enums\EstadoVacante;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Vacante;
use App\Models\Zona;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VacanteController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'categoria' => ['nullable', 'integer'],
            'zona' => ['nullable', 'integer'],
        ]);

        return view('publico.vacantes.index', [
            'vacantes' => Vacante::publicadas()->filtrar($filtros)
                ->with(['categoria', 'zona', 'empleador.perfilEmpleador'])
                ->latest()->paginate(12)->withQueryString(),
            'categorias' => Categoria::activas()->get(),
            'zonas' => Zona::activas()->get(),
            'filtros' => $filtros,
        ]);
    }

    public function show(Vacante $vacante): View
    {
        // Una vacante suspendida o cerrada no se muestra al público.
        abort_unless($vacante->estado === EstadoVacante::Abierta || $vacante->estado === EstadoVacante::Cubierta, 404);

        $vacante->load(['categoria', 'zona', 'empleador.perfilEmpleador']);

        return view('publico.vacantes.show', [
            'vacante' => $vacante,
            'parecidas' => Vacante::publicadas()->where('categoria_id', $vacante->categoria_id)
                ->whereKeyNot($vacante->id)->with(['categoria', 'zona', 'empleador.perfilEmpleador'])->latest()->take(3)->get(),
        ]);
    }
}
