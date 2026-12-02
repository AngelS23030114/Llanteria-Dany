<?php
<<<<<<< HEAD
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Producto;
use App\Http\Resources\ProductoResource;
use App\Http\Resources\ProductoCollection;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;

class ProductoController extends Controller
{
    public function index()
    {
        return new ProductoCollection(
            Producto::with('proveedor')->get()
        );
    }

    public function show(Producto $producto)
    {
        return new ProductoResource(
            $producto->load('proveedor')
        );
    }

    public function store(StoreProductoRequest $request)
{
    $producto = Producto::create($request->validated());

    return response()->json([
        'mensaje' => 'Producto registrado correctamente',
        'data' => new ProductoResource($producto)
    ], 201);
}

public function update(UpdateProductoRequest $request, Producto $producto)
{
    $producto->update($request->validated());

    return response()->json([
        'mensaje' => 'Producto actualizado correctamente',
        'data' => new ProductoResource($producto)
    ], 200);
}

public function destroy(Producto $producto)
{
    $producto->delete();

    return response()->json([
        'mensaje' => 'Producto eliminado correctamente'
    ], 200);
}
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoCollection;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ProductoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:productos.ver', only: ['index', 'show']),
            new Middleware('permission:productos.crear', only: ['store']),
            new Middleware('permission:productos.editar', only: ['update']),
            new Middleware('permission:productos.eliminar', only: ['destroy']),
        ];
    }

    public function index()
    {
        return new ProductoCollection(
            Producto::with('proveedor')->get()
        );
    }

    public function show(Producto $producto)
    {
        return new ProductoResource(
            $producto->load('proveedor')
        );
    }

    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return response()->json([
            'mensaje' => 'Producto registrado correctamente',
            'data' => new ProductoResource($producto),
        ], 201);
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return response()->json([
            'mensaje' => 'Producto actualizado correctamente',
            'data' => new ProductoResource($producto),
        ], 200);
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente',
        ], 200);
    }
}
