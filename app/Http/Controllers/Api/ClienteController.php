<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;

class ClienteController
{
      public function index()
    {
        return ClienteResource::collection(
            Cliente::with('ventas')->get()
        );
    }

    public function show(Cliente $cliente)
    {
        return new ClienteResource(
            $cliente->load('ventas')
        );
    }
}
