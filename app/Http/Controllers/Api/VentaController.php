<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Http\Resources\VentaCollection;
use App\Http\Resources\VentaResource;
use App\Models\Venta;

class VentaController extends Controller
{
    public function index()
    {
        return new VentaCollection(
            Venta::with('cliente', 'empleado', 'detalles.producto')->get()
        );
    }

    public function show(Venta $venta)
    {
        return new VentaResource(
            $venta->load('cliente', 'empleado', 'detalles.producto')
        );
    }

    public function store(StoreVentaRequest $request)
    {
        $venta = Venta::create($request->validated());

        return response()->json([
            'mensaje' => 'Venta registrada correctamente',
            'data' => new VentaResource(
                $venta->load('cliente', 'empleado', 'detalles.producto')
            ),
        ], 201);
    }

    public function update(UpdateVentaRequest $request, Venta $venta)
    {
        $venta->update($request->validated());

        return response()->json([
            'mensaje' => 'Venta actualizada correctamente',
            'data' => new VentaResource(
                $venta->load('cliente', 'empleado', 'detalles.producto')
            ),
        ], 200);
    }

    public function destroy(Venta $venta)
    {
        $venta->delete();

        return response()->json([
            'mensaje' => 'Venta eliminada correctamente',
        ], 200);
    }
}
