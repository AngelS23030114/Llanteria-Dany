<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class EmpleadoController
{
     public function index()
    {
        return EmpleadoResource::collection(
            Empleado::with('ventas')->get()
        );
    }

    public function show(Empleado $empleado)
    {
        return new EmpleadoResource(
            $empleado->load('ventas')
        );
    }
}
