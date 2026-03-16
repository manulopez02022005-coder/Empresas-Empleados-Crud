<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $fillable = [
        'nombre',
        'apellido',
        'telefono',
        'empresa_id',
    ];


    public function empresa()
    {
        return $this->belongsTo(Empresa::class);
    }
}