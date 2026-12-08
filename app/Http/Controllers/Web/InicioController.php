<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Vacante;
use App\Models\Zona;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function __invoke(): View
    {
        return view('publico.inicio', [
            'categorias' => Categoria::activas()->withCount(['vacantes' => fn ($q) => $q->publicadas()])->get(),
            'zonas' => Zona::activas()->get(),
            'recientes' => Vacante::publicadas()->with(['categoria', 'zona', 'empleador.perfilEmpleador'])->latest()->take(6)->get(),
            'totalAbiertas' => Vacante::publicadas()->count(),
        ]);
    }
}
