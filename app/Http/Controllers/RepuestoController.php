<?php

namespace App\Http\Controllers;

use App\Models\Repuesto;
use Illuminate\Http\Request;

class RepuestoController extends Controller
{
    public function listar()
    {
        $repuestos = Repuesto::all();
        return view('repuestos.index', compact('repuestos'));
    }

    public function crear()
    {
        return view('repuestos.create');
    }

    public function guardar(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        Repuesto::create($request->all());

        return redirect()->route('repuestos.listar')->with('success', 'Repuesto creado correctamente.');
    }

    public function editar($id)
    {
        $repuesto = Repuesto::findOrFail($id);
        return view('repuestos.edit', compact('repuesto'));
    }

    public function actualizar(Request $request, $id)
    {
        $repuesto = Repuesto::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'categoria' => 'required|string|max:50',
            'precio' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $repuesto->update($request->all());

        return redirect()->route('repuestos.listar')->with('success', 'Repuesto actualizado correctamente.');
    }

    public function eliminar($id)
    {
        $repuesto = Repuesto::findOrFail($id);
        $repuesto->delete();

        return redirect()->route('repuestos.listar')->with('success', 'Repuesto eliminado correctamente.');
    }
}
