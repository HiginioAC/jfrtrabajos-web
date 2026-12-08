<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\SesionController;
use App\Http\Controllers\Empleador;
use App\Http\Controllers\PanelController;
use App\Http\Controllers\Web\InicioController;
use App\Http\Controllers\Web\VacanteController;
use Illuminate\Support\Facades\Route;

// Sitio público
Route::get('/', InicioController::class)->name('inicio');
Route::get('/vacantes', [VacanteController::class, 'index'])->name('vacantes.index');
Route::get('/vacantes/{vacante}', [VacanteController::class, 'show'])->name('vacantes.show');

// Cuentas
Route::middleware('guest')->group(function () {
    Route::get('/entrar', [SesionController::class, 'create'])->name('entrar');
    Route::post('/entrar', [SesionController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/salir', [SesionController::class, 'destroy'])->name('salir');
    Route::get('/panel', PanelController::class)->name('panel');

    // Empleador: sus vacantes (crear, editar, borrar)
    Route::middleware('rol:empleador')->name('empleador.')->group(function () {
        Route::resource('mis-vacantes', Empleador\VacanteController::class)
            ->except('show')
            ->parameters(['mis-vacantes' => 'vacante'])
            ->names('vacantes');
    });

    // Administrador: catálogos y moderación
    Route::middleware('rol:administrador')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/', Admin\PanelController::class)->name('panel');
        Route::resource('categorias', Admin\CategoriaController::class)->except('show')->parameters(['categorias' => 'categoria']);
        Route::resource('zonas', Admin\ZonaController::class)->except('show')->parameters(['zonas' => 'zona']);
        Route::get('vacantes', [Admin\VacanteController::class, 'index'])->name('vacantes.index');
        Route::patch('vacantes/{vacante}/suspender', [Admin\VacanteController::class, 'suspender'])->name('vacantes.suspender');
        Route::patch('vacantes/{vacante}/reactivar', [Admin\VacanteController::class, 'reactivar'])->name('vacantes.reactivar');
    });
});
