<?php

namespace App\Http\Controllers;

use App\Models\OrdenTrabajo;
use App\Models\Cliente;
use App\Models\Vehiculo;
use App\Models\Repuesto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdenTrabajoController extends Controller
{
    public function index()
    {
        $ordenes = OrdenTrabajo::with('cliente', 'vehiculo', 'repuestos')->get();
        return response()->json($ordenes);
    }

    public function create()
    {
        $clientes = Cliente::all();
        $vehiculos = Vehiculo::all();
        $repuestos = Repuesto::all();

        return response()->json([
            'clientes' => $clientes,
            'vehiculos' => $vehiculos,
            'repuestos' => $repuestos
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'cliente_id' => 'required|exists:clientes,id',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'fecha_hora' => 'required|date',
            'estado' => 'required|in:pendiente,en proceso,finalizada',
            'repuestos' => 'required|array',
            'repuestos.*.id' => 'required|exists:repuestos,id',
            'repuestos.*.cantidad' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Calcular total
            $total = 0;
            foreach ($request->repuestos as $item) {
                $repuesto = Repuesto::findOrFail($item['id']);
                $total += $repuesto->precio * $item['cantidad'];
            }

            // Crear orden
            $orden = OrdenTrabajo::create([
                'cliente_id' => $request->cliente_id,
                'vehiculo_id' => $request->vehiculo_id,
                'fecha_hora' => $request->fecha_hora,
                'estado' => $request->estado,
                'total' => $total
            ]);

            // Asociar repuestos y actualizar stock
            foreach ($request->repuestos as $item) {
                $repuesto = Repuesto::findOrFail($item['id']);

                // Verificamos stock
                if ($repuesto->stock < $item['cantidad']) {
                    throw new \Exception("Stock insuficiente para el repuesto: {$repuesto->nombre}");
                }

                $orden->repuestos()->attach($repuesto->id, ['cantidad' => $item['cantidad']]);

                // Reducir stock
                $repuesto->stock -= $item['cantidad'];
                $repuesto->save();
            }

            DB::commit();

            return response()->json(['success' => 'Orden de trabajo creada correctamente']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => $e->getMessage()], 400);
        }
    }

    public function show($id)
    {
        $orden = OrdenTrabajo::with('cliente', 'vehiculo', 'repuestos')->findOrFail($id);
        return response()->json($orden);
    }

    public function destroy($id)
    {
        $orden = OrdenTrabajo::findOrFail($id);
        $orden->delete();

        return response()->json(['success' => 'Orden eliminada correctamente']);
    }
}
