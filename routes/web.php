<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\EmpleadoController;

Route::get('/', function () {
    return redirect()->route('empresas.index');
});

Route::resource('empresas', EmpresaController::class);
Route::resource('empleados', EmpleadoController::class);
