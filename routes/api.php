<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\EmpleadoController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\ProveedorController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\DetalleVentaController;
use App\Http\Controllers\Api\Auth\LoginController;


// Ruta publica para iniciar sesion
Route::post('/login', [LoginController::class, 'login']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Cerrar sesion
    Route::post('/logout', [LoginController::class, 'logout']);

    // Obtener usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
 });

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
