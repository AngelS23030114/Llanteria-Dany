<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\EmpleadoController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\ProveedorController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\DetalleVentaController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('clientes', ClienteController::class)->only(['index', 'show']);
Route::apiResource('empleados', EmpleadoController::class)->only(['index', 'show']);
Route::apiResource('productos', ProductoController::class)->only(['index', 'show']);
Route::apiResource('proveedores', ProveedorController::class)->only(['index', 'show']);
Route::apiResource('ventas', VentaController::class)->only(['index', 'show']);
Route::apiResource('detalle-ventas', DetalleVentaController::class)->only(['index', 'show']);

Route::apiResource('clientes', ClienteController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy']);

Route::apiResource('empleados', EmpleadoController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy']);

Route::apiResource('productos', ProductoController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy']);

Route::apiResource('proveedores', ProveedorController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy'])
    ->parameters(['proveedores' => 'proveedor']);

Route::apiResource('ventas', VentaController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy']);

Route::apiResource('detalle-ventas', DetalleVentaController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy']);
