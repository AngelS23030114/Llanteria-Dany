<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Venta;
use App\Http\Resources\VentaResource;
use App\Http\Resources\VentaCollection;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;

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

    return new VentaResource($venta->load('cliente', 'empleado', 'detalles.producto'));
}

public function update(UpdateVentaRequest $request, Venta $venta)
{
    $venta->update($request->validated());

    return new VentaResource($venta->load('cliente', 'empleado', 'detalles.producto'));
}
}