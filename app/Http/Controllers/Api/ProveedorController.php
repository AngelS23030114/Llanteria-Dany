<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ProveedorController
{
    public function index()
    {
        return ProveedorResource::collection(
            Proveedor::with('productos')->get()
        );
    }

    public function show(Proveedor $proveedor)
    {
        return new ProveedorResource(
            $proveedor->load('productos')
        );
    }
}
