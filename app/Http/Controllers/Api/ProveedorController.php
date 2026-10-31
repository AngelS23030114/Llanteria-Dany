<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use App\Http\Resources\ProveedorResource;
use App\Http\Resources\ProveedorCollection;
use App\Models\Producto;
use App\Http\Requests\StoreProveedorRequest;
use App\Http\Requests\UpdateProveedorRequest;

class ProveedorController extends Controller
{
    public function index()
    {
        return new ProveedorCollection(
            Proveedor::with('productos')->get()
        );
    }

    public function show(Proveedor $proveedor)
    {
        return new ProveedorResource(
            $proveedor->load('productos')
        );
    }
    public function productos()
{
    return $this->hasMany(Producto::class, 'prod_id_proveedor', 'prov_id_proveedor');
}

public function store(StoreProveedorRequest $request)
{
    $proveedor = Proveedor::create($request->validated());

    return response()->json([
        'mensaje' => 'Proveedor registrado correctamente',
        'data' => new ProveedorResource($proveedor)
    ], 201);
}

public function update(UpdateProveedorRequest $request, Proveedor $proveedor)
{
    $proveedor->update($request->validated());

    $proveedor->refresh();

    return response()->json([
        'mensaje' => 'Proveedor actualizado correctamente',
        'data' => new ProveedorResource($proveedor)
    ], 200);
}

public function destroy(Proveedor $proveedor)
{
    $proveedor->delete();

    return response()->json([
        'mensaje' => 'Proveedor eliminado correctamente'
    ], 200);
}
}
