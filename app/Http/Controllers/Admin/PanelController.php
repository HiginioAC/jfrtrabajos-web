<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoVacante;
use App\Enums\Rol;
use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\User;
use App\Models\Vacante;
use App\Models\Zona;
use Illuminate\View\View;

class PanelController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.panel', [
            'conteos' => [
                ['Vacantes abiertas', Vacante::where('estado', EstadoVacante::Abierta)->count(), 'work'],
                ['Vacantes suspendidas', Vacante::where('estado', EstadoVacante::Suspendida)->count(), 'block'],
                ['Empleadores', User::where('rol', Rol::Empleador)->count(), 'storefront'],
                ['Oficios activos', Categoria::where('activa', true)->count(), 'construction'],
                ['Zonas activas', Zona::where('activa', true)->count(), 'location_on'],
            ],
            'ultimas' => Vacante::with(['categoria', 'empleador'])->latest()->take(5)->get(),
        ]);
    }
}
