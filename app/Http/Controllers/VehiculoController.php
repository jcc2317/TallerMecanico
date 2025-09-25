<?php

namespace App\Http\Controllers;

use App\Models\Vehiculo;
use Illuminate\Http\Request;

class VehiculoController extends Controller
{
    // Mostrar listado de vehículos
    public function listar()
    {
        $vehiculos = Vehiculo::all();
        return view('vehiculos.index', compact('vehiculos'));
    }

    // Mostrar formulario para crear vehículo
    public function crear()
    {
        return view('vehiculos.create');
    }

    // Guardar nuevo vehículo
    public function guardar(Request $request)
    {
        $request->validate([
            'patente' => ['required', 'string', 'unique:vehiculos,patente', 'regex:/^[A-Z0-9]{6,7}$/i'],
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'tipo' => 'required|in:sedan,hatchback,suv,station wagon,pick up,jeep',
        ], [
            'patente.regex' => 'La patente debe tener entre 6 y 7 caracteres alfanuméricos.',
        ]);

        Vehiculo::create($request->all());

        return redirect()->route('vehiculos.listar')->with('success', 'Vehículo creado correctamente.');
    }

    // Mostrar formulario para editar vehículo
    public function editar($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        return view('vehiculos.edit', compact('vehiculo'));
    }

    // Actualizar vehículo existente
    public function actualizar(Request $request, $id)
    {
        $vehiculo = Vehiculo::findOrFail($id);

        $request->validate([
            'patente' => ['required', 'string', 'regex:/^[A-Z0-9]{6,7}$/i', 'unique:vehiculos,patente,' . $vehiculo->id],
            'marca' => 'required|string|max:50',
            'modelo' => 'required|string|max:50',
            'anio' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'tipo' => 'required|in:sedan,hatchback,suv,station wagon,pick up,jeep',
        ], [
            'patente.regex' => 'La patente debe tener entre 6 y 7 caracteres alfanuméricos.',
        ]);

        $vehiculo->update($request->all());

        return redirect()->route('vehiculos.listar')->with('success', 'Vehículo actualizado correctamente.');
    }

    // Eliminar vehículo
    public function eliminar($id)
    {
        $vehiculo = Vehiculo::findOrFail($id);
        $vehiculo->delete();

        return redirect()->route('vehiculos.listar')->with('success', 'Vehículo eliminado correctamente.');
    }
}
