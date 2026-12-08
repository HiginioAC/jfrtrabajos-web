<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoVacante;
use App\Http\Controllers\Controller;
use App\Http\Requests\SuspenderVacanteRequest;
use App\Models\Vacante;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Moderación: el administrador no crea vacantes, solo las suspende o reactiva. */
class VacanteController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'q' => ['nullable', 'string', 'max:80'],
            'estado' => ['nullable', Rule::enum(EstadoVacante::class)],
        ]);

        return view('admin.vacantes.index', [
            'vacantes' => Vacante::filtrar($filtros)
                ->when($filtros['estado'] ?? null, fn ($q, $estado) => $q->where('estado', $estado))
                ->with(['categoria', 'zona', 'empleador'])->latest()->paginate(15)->withQueryString(),
            'estados' => EstadoVacante::cases(),
            'filtros' => $filtros,
        ]);
    }

    public function suspender(SuspenderVacanteRequest $request, Vacante $vacante): RedirectResponse
    {
        $vacante->forceFill([
            'estado' => EstadoVacante::Suspendida,
            'motivo_suspension' => $request->validated('motivo_suspension'),
        ])->save();

        return back()->with('exito', 'Suspendiste "'.$vacante->titulo.'".');
    }

    public function reactivar(Request $request, Vacante $vacante): RedirectResponse
    {
        abort_unless($request->user()->can('moderar', Vacante::class), 403);

        $vacante->forceFill(['estado' => EstadoVacante::Abierta, 'motivo_suspension' => null])->save();

        return back()->with('exito', 'Reactivaste "'.$vacante->titulo.'".');
    }
}
