<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use App\Http\Resources\EmpleadoCollection;
use App\Http\Resources\EmpleadoResource;
use App\Models\Empleado;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class EmpleadoController extends Controller
{
    #[OA\Get(
        path: "/api/empleados",
        summary: "Obtener todos los empleados",
        tags: ["Empleados"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de empleados"
            )
        ]
    )]
    public function index()
    {
        return new EmpleadoCollection(
            Empleado::with('ventas')->get()
        );
    }

    #[OA\Get(
        path: "/api/empleados/{empleado}",
        summary: "Obtener un empleado por ID",
        tags: ["Empleados"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "empleado",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Empleado encontrado"),
            new OA\Response(response: 404, description: "Empleado no encontrado")
        ]
    )]
    public function show(Empleado $empleado)
    {
        return new EmpleadoResource(
            $empleado->load('ventas')
        );
    }

    #[OA\Post(
        path: "/api/empleados",
        summary: "Registrar un empleado",
        tags: ["Empleados"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "emp_nombre",
                    "emp_ap_paterno",
                    "emp_ap_mater",
                    "emp_correo",
                    "emp_contrasena",
                    "emp_telefono",
                    "emp_telefono_emergencia",
                    "emp_fecha_ingreso"
                ],
                properties: [
                    new OA\Property(property: "emp_nombre", type: "string", example: "Pedro"),
                    new OA\Property(property: "emp_ap_paterno", type: "string", example: "López"),
                    new OA\Property(property: "emp_ap_mater", type: "string", example: "García"),
                    new OA\Property(property: "emp_correo", type: "string", format: "email", example: "empleado@llanteria.com"),
                    new OA\Property(property: "emp_contrasena", type: "string", format: "password", example: "Empleado123"),
                    new OA\Property(property: "emp_telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "emp_telefono_emergencia", type: "string", example: "7861234568"),
                    new OA\Property(property: "emp_fecha_ingreso", type: "string", format: "date", example: "2026-12-01")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Empleado registrado correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Put(
        path: "/api/empleados/{empleado}",
        summary: "Actualizar un empleado",
        tags: ["Empleados"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "empleado",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "emp_nombre", type: "string", example: "Pedro"),
                    new OA\Property(property: "emp_ap_paterno", type: "string", example: "López"),
                    new OA\Property(property: "emp_ap_mater", type: "string", example: "García"),
                    new OA\Property(property: "emp_correo", type: "string", format: "email", example: "empleado@llanteria.com"),
                    new OA\Property(property: "emp_contrasena", type: "string", format: "password", example: "Empleado123"),
                    new OA\Property(property: "emp_telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "emp_telefono_emergencia", type: "string", example: "7861234568"),
                    new OA\Property(property: "emp_fecha_ingreso", type: "string", format: "date", example: "2026-12-01")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Empleado actualizado correctamente"),
            new OA\Response(response: 404, description: "Empleado no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/empleados/{empleado}",
        summary: "Eliminar un empleado",
        tags: ["Empleados"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "empleado",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Empleado eliminado correctamente"),
            new OA\Response(response: 404, description: "Empleado no encontrado")
        ]
    )]
    public function destroy(Empleado $empleado)
    {
        $empleado->delete();

        return response()->json([
            'mensaje' => 'Empleado eliminado correctamente',
        ], 200);
    }
}
