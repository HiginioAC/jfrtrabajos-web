<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Catálogo de categorias: no se borran, se activan o desactivan. */
class CategoriaController extends Controller
{
    public function index(): View
    {
        return view('admin.categorias.index', [
            'categorias' => Categoria::withCount('vacantes')->orderBy('nombre')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.categorias.form', ['categoria' => new Categoria(['activa' => true])]);
    }

    public function store(CategoriaRequest $request): RedirectResponse
    {
        $categoria = Categoria::create($request->validated() + ['activa' => $request->boolean('activa')]);

        return redirect()->route('admin.categorias.index')->with('exito', 'Agregaste "'.$categoria->nombre.'".');
    }

    public function edit(Categoria $categoria): View
    {
        return view('admin.categorias.form', ['categoria' => $categoria]);
    }

    public function update(CategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($request->validated() + ['activa' => $request->boolean('activa')]);

        return redirect()->route('admin.categorias.index')->with('exito', 'Guardaste los cambios de "'.$categoria->nombre.'".');
    }

    public function destroy(Categoria $categoria): RedirectResponse
    {
        $categoria->update(['activa' => ! $categoria->activa]);

        $accion = $categoria->activa ? 'Activaste' : 'Desactivaste';

        return redirect()->route('admin.categorias.index')->with('exito', $accion.' "'.$categoria->nombre.'".');
    }
}
