<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenTrabajo extends Model
{
    protected $fillable = ['cliente_id', 'vehiculo_id', 'fecha_hora', 'estado', 'total'];
    public $timestamps = false;

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function repuestos()
    {
        return $this->belongsToMany(Repuesto::class, 'orden_repuesto')
                    ->withPivot('cantidad');
    }
}
