<?php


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

    return new ProductoResource($producto);
}

public function update(UpdateProductoRequest $request, Producto $producto)
{
    $producto->update($request->validated());

    return new ProductoResource($producto);
}
}
