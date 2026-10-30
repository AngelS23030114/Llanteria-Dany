<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class DetalleVentaController
{
   public function index()
    {
        return DetalleVentaResource::collection(
            DetalleVenta::with('venta', 'producto')->get()
        );
    }

    public function show(DetalleVenta $detalleVenta)
    {
        return new DetalleVentaResource(
            $detalleVenta->load('venta', 'producto')
        );
    }
}
