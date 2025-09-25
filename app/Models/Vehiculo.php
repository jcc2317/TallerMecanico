<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    protected $fillable = ['patente', 'marca', 'modelo', 'anio', 'tipo'];

    // No timestamps si no están en la tabla
    public $timestamps = false;
}
