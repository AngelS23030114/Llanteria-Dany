<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ProductoController
{
   public function index()
{
    return ProductoResource::collection(
        Producto::with('proveedor')->get()
    );
}

public function show(Producto $producto)
{
    return new ProductoResource(
        $producto->load('proveedor')
    );
}
}
