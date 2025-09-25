<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    // Campos que se pueden asignar en masa
    protected $fillable = [
        'run',
        'nombres',
        'apellidos',
        'telefono',
        'correo',
        'direccion'
    ];

}
