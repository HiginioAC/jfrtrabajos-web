<?php

namespace App\Http\Controllers\Empleador;

use App\Enums\EstadoVacante;
use App\Enums\TipoPago;
use App\Http\Controllers\Controller;
use App\Http\Requests\VacanteRequest;
use App\Models\Categoria;
use App\Models\Vacante;
use App\Models\Zona;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class VacanteController extends Controller
{
    public function index(Request $request): View
    {
        return view('empleador.vacantes.index', [
            'vacantes' => $request->user()->vacantes()->with(['categoria', 'zona'])->latest()->paginate(12),
        ]);
    }

    public function create(): View
    {
        return view('empleador.vacantes.form', $this->datosFormulario(new Vacante(['puestos' => 1, 'tipo_pago' => TipoPago::Dia])));
    }

    public function store(VacanteRequest $request): RedirectResponse
    {
        $vacante = new Vacante($request->validated());
        $vacante->estado = EstadoVacante::Abierta;
        $request->user()->vacantes()->save($vacante);

        return redirect()->route('empleador.vacantes.index')->with('exito', 'Publicaste la vacante "'.$vacante->titulo.'".');
    }

    public function edit(Vacante $vacante): View
    {
        Gate::authorize('update', $vacante);

        return view('empleador.vacantes.form', $this->datosFormulario($vacante));
    }

    public function update(VacanteRequest $request, Vacante $vacante): RedirectResponse
    {
        abort_if($vacante->estado === EstadoVacante::Suspendida, 409, 'El administrador suspendió esta vacante; no se puede editar.');

        $vacante->update($request->validated());

        return redirect()->route('empleador.vacantes.index')->with('exito', 'Guardaste los cambios de "'.$vacante->titulo.'".');
    }

    public function destroy(Vacante $vacante): RedirectResponse
    {
        Gate::authorize('delete', $vacante);
        $vacante->delete();

        return redirect()->route('empleador.vacantes.index')->with('exito', 'Borraste la vacante "'.$vacante->titulo.'".');
    }

    private function datosFormulario(Vacante $vacante): array
    {
        return [
            'vacante' => $vacante,
            'categorias' => Categoria::activas()->get(),
            'zonas' => Zona::activas()->get(),
            'tiposPago' => TipoPago::cases(),
            'estados' => EstadoVacante::paraEmpleador(),
        ];
    }
}
