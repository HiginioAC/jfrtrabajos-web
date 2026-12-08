<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ZonaRequest;
use App\Models\Zona;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Catálogo de zonas: no se borran, se activan o desactivan. */
class ZonaController extends Controller
{
    public function index(): View
    {
        return view('admin.zonas.index', [
            'zonas' => Zona::withCount('vacantes')->orderBy('nombre')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.zonas.form', ['zona' => new Zona(['activa' => true])]);
    }

    public function store(ZonaRequest $request): RedirectResponse
    {
        $zona = Zona::create($request->validated() + ['activa' => $request->boolean('activa')]);

        return redirect()->route('admin.zonas.index')->with('exito', 'Agregaste "'.$zona->nombre.'".');
    }

    public function edit(Zona $zona): View
    {
        return view('admin.zonas.form', ['zona' => $zona]);
    }

    public function update(ZonaRequest $request, Zona $zona): RedirectResponse
    {
        $zona->update($request->validated() + ['activa' => $request->boolean('activa')]);

        return redirect()->route('admin.zonas.index')->with('exito', 'Guardaste los cambios de "'.$zona->nombre.'".');
    }

    public function destroy(Zona $zona): RedirectResponse
    {
        $zona->update(['activa' => ! $zona->activa]);

        $accion = $zona->activa ? 'Activaste' : 'Desactivaste';

        return redirect()->route('admin.zonas.index')->with('exito', $accion.' "'.$zona->nombre.'".');
    }
}
