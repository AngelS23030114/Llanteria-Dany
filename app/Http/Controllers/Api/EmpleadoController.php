<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Http\Resources\EmpleadoCollection;
use App\Http\Resources\EmpleadoResource;
use App\Models\Empleado;
use Illuminate\Support\Facades\Hash;

class EmpleadoController extends Controller
{
    public function index()
    {
        return new EmpleadoCollection(
            Empleado::with('ventas')->get()
        );
    }

    public function show(Empleado $empleado)
    {
        return new EmpleadoResource(
            $empleado->load('ventas')
        );
    }

    public function store(StoreEmpleadoRequest $request)
    {
        $datos = $request->validated();

        $datos['emp_contrasena'] = Hash::make($datos['emp_contrasena']);

        $empleado = Empleado::create($datos);

        return response()->json([
            'mensaje' => 'Empleado registrado correctamente',
            'data' => new EmpleadoResource($empleado),
        ], 201);
    }

    public function update(UpdateEmpleadoRequest $request, Empleado $empleado)
    {
        $datos = $request->validated();

        if (isset($datos['emp_contrasena'])) {
            $datos['emp_contrasena'] = Hash::make($datos['emp_contrasena']);
        }

        $empleado->update($datos);

        return response()->json([
            'mensaje' => 'Empleado actualizado correctamente',
            'data' => new EmpleadoResource($empleado),
        ], 200);
    }

    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return response()->json([
            'mensaje' => 'Empleado eliminado correctamente',
        ], 200);
    }
}
