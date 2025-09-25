<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrdenTrabajo;

class Repuesto extends Model
{
    protected $fillable = ['nombre', 'categoria', 'precio', 'stock'];
    public $timestamps = false;

    public function ordenes()
    {
        return $this->belongsToMany(OrdenTrabajo::class, 'orden_repuesto')
                    ->withPivot('cantidad');
    }
}
