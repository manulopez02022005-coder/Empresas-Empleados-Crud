<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Empleado;
use App\Models\Empresa;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $empleados = Empleado::all();
        $empresas = Empresa::all();
        View::share('empleados', $empleados);
        View::share('empresas', $empresas);
    }
}
