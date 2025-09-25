<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VehiculoController;
use App\Http\Controllers\OrdenTrabajoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\RepuestoController;

Route::get('/', function () {
    return view('welcome');
});

// CLIENTES
Route::get('/clientes', [ClienteController::class, 'listar'])->name('clientes.listar');
Route::get('/clientes/crear', [ClienteController::class, 'crear'])->name('clientes.crear');
Route::post('/clientes/guardar', [ClienteController::class, 'guardar'])->name('clientes.guardar');
Route::get('/clientes/{id}/editar', [ClienteController::class, 'editar'])->name('clientes.editar');
Route::post('/clientes/{id}/actualizar', [ClienteController::class, 'actualizar'])->name('clientes.actualizar');
Route::post('/clientes/{id}/eliminar', [ClienteController::class, 'eliminar'])->name('clientes.eliminar');



// VEHICULOS
Route::get('/vehiculos', [VehiculoController::class, 'listar'])->name('vehiculos.listar');
Route::get('/vehiculos/crear', [VehiculoController::class, 'crear'])->name('vehiculos.crear');
Route::post('/vehiculos/guardar', [VehiculoController::class, 'guardar'])->name('vehiculos.guardar');
Route::get('/vehiculos/{id}/editar', [VehiculoController::class, 'editar'])->name('vehiculos.editar');
Route::post('/vehiculos/{id}/actualizar', [VehiculoController::class, 'actualizar'])->name('vehiculos.actualizar');
Route::post('/vehiculos/{id}/eliminar', [VehiculoController::class, 'eliminar'])->name('vehiculos.eliminar');



// REPUESTOS
Route::get('/repuestos', [RepuestoController::class, 'listar'])->name('repuestos.listar');
Route::get('/repuestos/crear', [RepuestoController::class, 'crear'])->name('repuestos.crear');
Route::post('/repuestos/guardar', [RepuestoController::class, 'guardar'])->name('repuestos.guardar');
Route::get('/repuestos/{id}/editar', [RepuestoController::class, 'editar'])->name('repuestos.editar');
Route::post('/repuestos/{id}/actualizar', [RepuestoController::class, 'actualizar'])->name('repuestos.actualizar');
Route::post('/repuestos/{id}/eliminar', [RepuestoController::class, 'eliminar'])->name('repuestos.eliminar');



Route::get('/ordenes', [OrdenTrabajoController::class, 'index'])->name('ordenes.index');
Route::get('/ordenes/crear', [OrdenTrabajoController::class, 'create'])->name('ordenes.create');
Route::post('/ordenes/guardar', [OrdenTrabajoController::class, 'store'])->name('ordenes.store');
Route::get('/ordenes/{id}', [OrdenTrabajoController::class, 'show'])->name('ordenes.show');
Route::post('/ordenes/{id}/eliminar', [OrdenTrabajoController::class, 'destroy'])->name('ordenes.destroy');



Route::get('/reportes/ordenes-cliente/{clienteId}', [ReporteController::class, 'ordenesPorCliente']);
Route::get('/reportes/ordenes-estado/{estado}', [ReporteController::class, 'ordenesPorEstado']);
Route::get('/reportes/repuestos-mas-utilizados', [ReporteController::class, 'repuestosMasUtilizados']);
Route::get('/reportes/total-recaudado', [ReporteController::class, 'totalRecaudado']);
