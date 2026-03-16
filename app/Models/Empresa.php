<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    protected $fillable = [
        'nombre',
        'direccion',
        'telefono',
    ];

    public function empleados()
    {
        return $this->hasMany(Empleado::class);
    }
}
