<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Vacante;
use App\Models\Zona;
use Illuminate\View\View;

class InicioController extends Controller
{
    /** Oficios destacados del inicio: foto (public/img/inicio) y color del mosaico, como en el prototipo. */
    private const DESTACADOS = [
        'Albañilería' => ['albanileria.jpg', 'oro'],
        'Cocina' => ['cocina.jpg', 'indigo'],
        'Limpieza' => ['limpieza.jpg', 'crema'],
        'Carpintería' => ['carpinteria.jpg', 'medianoche'],
    ];

    public function __invoke(): View
    {
        $categorias = Categoria::activas()->withCount(['vacantes' => fn ($q) => $q->publicadas()])->get();
        $recientes = Vacante::publicadas()->with(['categoria', 'zona', 'empleador.perfilEmpleador'])->latest()->take(6)->get();

        return view('publico.inicio', [
            'destacados' => $categorias->filter(fn ($c) => isset(self::DESTACADOS[$c->nombre]))
                ->sortBy(fn ($c) => array_search($c->nombre, array_keys(self::DESTACADOS)))
                ->map(fn ($c) => ['categoria' => $c, 'foto' => self::DESTACADOS[$c->nombre][0], 'color' => self::DESTACADOS[$c->nombre][1]])
                ->values(),
            'otrosOficios' => $categorias->reject(fn ($c) => isset(self::DESTACADOS[$c->nombre]))->values(),
            'zonas' => Zona::activas()->get(),
            'recientes' => $recientes,
            'destacada' => $recientes->first(),
        ]);
    }
}
