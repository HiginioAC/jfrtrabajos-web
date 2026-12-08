<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Fechas relativas en español ("hace 2 horas").
        Carbon::setLocale(config('app.locale'));

        // Rutas en español: /mis-vacantes/crear y /mis-vacantes/{vacante}/editar
        Route::resourceVerbs(['create' => 'crear', 'edit' => 'editar']);

        // Avisa en local si se olvida cargar una relación (evita N+1).
        Model::preventLazyLoading(! $this->app->isProduction());

        // En el hosting todo va por HTTPS.
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }
    }
}
