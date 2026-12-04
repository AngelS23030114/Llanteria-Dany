<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\DetalleVentaController;
use App\Http\Controllers\Api\EmpleadoController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\ProveedorController;
use App\Http\Controllers\Api\UserRoleController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\LoginController;

// Ruta pública para iniciar sesión
Route::post('/login', [LoginController::class, 'login']);

// Rutas protegidas con Sanctum
Route::middleware('auth:sanctum')->group(function () {

    // Cerrar sesión
    Route::post('/logout', [LoginController::class, 'logout']);

    // Obtener usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // Asignación de roles
    Route::post('/usuarios/{user}/asignar-rol', [UserRoleController::class, 'assignRole']);

    // CRUD de clientes
    Route::apiResource('clientes', ClienteController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->middlewareFor('index', 'can:ver-clientes')
        ->middlewareFor('show', 'can:ver-clientes')
        ->middlewareFor('store', 'can:crear-clientes')
        ->middlewareFor('update', 'can:editar-clientes')
        ->middlewareFor('destroy', 'can:eliminar-clientes');

    // CRUD de empleados
    Route::apiResource('empleados', EmpleadoController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->middlewareFor('index', 'can:ver-empleados')
        ->middlewareFor('show', 'can:ver-empleados')
        ->middlewareFor('store', 'can:crear-empleados')
        ->middlewareFor('update', 'can:editar-empleados')
        ->middlewareFor('destroy', 'can:eliminar-empleados');

    // CRUD de productos
    Route::apiResource('productos', ProductoController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->middlewareFor('index', 'can:ver-productos')
        ->middlewareFor('show', 'can:ver-productos')
        ->middlewareFor('store', 'can:crear-productos')
        ->middlewareFor('update', 'can:editar-productos')
        ->middlewareFor('destroy', 'can:eliminar-productos');

    // CRUD de proveedores
    Route::apiResource('proveedores', ProveedorController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->parameters(['proveedores' => 'proveedor'])
        ->middlewareFor('index', 'can:ver-proveedores')
        ->middlewareFor('show', 'can:ver-proveedores')
        ->middlewareFor('store', 'can:crear-proveedores')
        ->middlewareFor('update', 'can:editar-proveedores')
        ->middlewareFor('destroy', 'can:eliminar-proveedores');

    // CRUD de ventas
    Route::apiResource('ventas', VentaController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->middlewareFor('index', 'can:ver-ventas')
        ->middlewareFor('show', 'can:ver-ventas')
        ->middlewareFor('store', 'can:crear-ventas')
        ->middlewareFor('update', 'can:editar-ventas')
        ->middlewareFor('destroy', 'can:eliminar-ventas');

    // CRUD de detalles de ventas
    Route::apiResource('detalle-ventas', DetalleVentaController::class)
        ->only(['index', 'show', 'store', 'update', 'destroy'])
        ->middlewareFor('index', 'can:ver-detalle-ventas')
        ->middlewareFor('show', 'can:ver-detalle-ventas')
        ->middlewareFor('store', 'can:crear-detalle-ventas')
        ->middlewareFor('update', 'can:editar-detalle-ventas')
        ->middlewareFor('destroy', 'can:eliminar-detalle-ventas');
});

// Ruta para solicitudes OPTIONS (CORS)
Route::options('/{any}', function () {
    return response()->noContent();
})->where('any', '.*');
