<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\OrdenTrabajo;

class ReporteController extends Controller
{
    // 1. Órdenes por cliente
    public function ordenesPorCliente($clienteId)
    {
        $ordenes = OrdenTrabajo::with('vehiculo', 'repuestos')
                    ->where('cliente_id', $clienteId)
                    ->get();

        return response()->json($ordenes);
    }

    // 2. Órdenes por estado
    public function ordenesPorEstado($estado)
    {
        $ordenes = OrdenTrabajo::with('cliente', 'vehiculo')
                    ->where('estado', $estado)
                    ->get();

        return response()->json($ordenes);
    }

    // 3. Repuestos más utilizados
    public function repuestosMasUtilizados()
    {
        $repuestos = DB::table('orden_repuesto')
            ->join('repuestos', 'repuestos.id', '=', 'orden_repuesto.repuesto_id')
            ->select('repuestos.nombre', 'repuestos.categoria', DB::raw('SUM(orden_repuesto.cantidad) as total_usado'))
            ->groupBy('repuestos.id', 'repuestos.nombre', 'repuestos.categoria')
            ->orderByDesc('total_usado')
            ->get();

        return response()->json($repuestos);
    }

    // 4. Total recaudado
    public function totalRecaudado()
    {
        $total = OrdenTrabajo::sum('total');
        return response()->json(['total_recaudado' => $total]);
    }
}
