<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDetalleVentaRequest;
use App\Http\Requests\UpdateDetalleVentaRequest;
use App\Http\Resources\DetalleVentaCollection;
use App\Http\Resources\DetalleVentaResource;
use App\Models\DetalleVenta;

class DetalleVentaController extends Controller
{
    public function index()
    {
        return new DetalleVentaCollection(
            DetalleVenta::with('venta', 'producto')->get()
        );
    }

    public function show(DetalleVenta $detalle_venta)
    {
        return new DetalleVentaResource(
            $detalle_venta->load('venta', 'producto')
        );
    }

    public function store(StoreDetalleVentaRequest $request)
    {
        $detalle = DetalleVenta::create($request->validated());

        return response()->json([
            'mensaje' => 'Detalle de venta registrado correctamente',
            'data' => new DetalleVentaResource(
                $detalle->load('venta', 'producto')
            ),
        ], 201);
    }

    public function update(UpdateDetalleVentaRequest $request, DetalleVenta $detalle_venta)
    {
        $detalle_venta->update($request->validated());

        return response()->json([
            'mensaje' => 'Detalle de venta actualizado correctamente',
            'data' => new DetalleVentaResource(
                $detalle_venta->load('venta', 'producto')
            ),
        ], 200);
    }

    public function destroy(DetalleVenta $detalle_venta)
    {
        $detalle_venta->delete();

        return response()->json([
            'mensaje' => 'Detalle de venta eliminado correctamente',
        ], 200);
    }
}

