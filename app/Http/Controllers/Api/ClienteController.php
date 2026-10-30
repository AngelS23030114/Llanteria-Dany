<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cliente;
use App\Http\Resources\ClienteResource;
use App\Http\Resources\ClienteCollection;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;

class ClienteController extends Controller
{
    public function index()
    {
        return new ClienteCollection(
            Cliente::with('ventas')->get()
        );
    }

    public function show(Cliente $cliente)
    {
        return new ClienteResource(
            $cliente->load('ventas')
        );
    }

    public function store(StoreClienteRequest $request)
{
    $cliente = Cliente::create($request->validated());

    return new ClienteResource($cliente);
}

public function update(UpdateClienteRequest $request, Cliente $cliente)
{
    $cliente->update($request->validated());

    return new ClienteResource($cliente);
}

}
