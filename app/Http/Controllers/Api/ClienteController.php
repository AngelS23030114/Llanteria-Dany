<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteCollection;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Support\Facades\Hash;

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
        $datos = $request->validated();

        $datos['cli_contrasena'] = Hash::make($datos['cli_contrasena']);

        $cliente = Cliente::create($datos);

        return response()->json([
            'mensaje' => 'Cliente registrado correctamente',
            'data' => new ClienteResource($cliente),
        ], 201);
    }

    public function update(UpdateClienteRequest $request, Cliente $cliente)
    {
        $datos = $request->validated();

        if (isset($datos['cli_contrasena'])) {
            $datos['cli_contrasena'] = Hash::make($datos['cli_contrasena']);
        }

        $cliente->update($datos);

        return response()->json([
            'mensaje' => 'Cliente actualizado correctamente',
            'data' => new ClienteResource($cliente),
        ], 200);
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return response()->json([
            'mensaje' => 'Cliente eliminado correctamente',
        ], 200);
    }
}
