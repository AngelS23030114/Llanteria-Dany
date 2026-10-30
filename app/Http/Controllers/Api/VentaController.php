<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class VentaController
{
      public function index()
    {
        return VentaResource::collection(
            Venta::with('cliente', 'empleado', 'detalles.producto')->get()
        );
    }

    public function show(Venta $venta)
    {
        return new VentaResource(
            $venta->load('cliente', 'empleado', 'detalles.producto')
        );
    }
}
