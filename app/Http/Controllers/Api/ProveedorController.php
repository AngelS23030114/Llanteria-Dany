<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProveedorRequest;
use App\Http\Requests\UpdateProveedorRequest;
use App\Http\Resources\ProveedorCollection;
use App\Http\Resources\ProveedorResource;
use App\Models\Proveedor;
use OpenApi\Attributes as OA;

class ProveedorController extends Controller
{
    #[OA\Get(
        path: "/api/proveedores",
        summary: "Obtener todos los proveedores",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de proveedores"
            )
        ]
    )]
    public function index()
    {
        return new ProveedorCollection(
            Proveedor::with('productos')->get()
        );
    }

    #[OA\Get(
        path: "/api/proveedores/{proveedor}",
        summary: "Obtener un proveedor por ID",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "proveedor",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Proveedor encontrado"),
            new OA\Response(response: 404, description: "Proveedor no encontrado")
        ]
    )]
    public function show(Proveedor $proveedor)
    {
        return new ProveedorResource(
            $proveedor->load('productos')
        );
    }

    #[OA\Post(
        path: "/api/proveedores",
        summary: "Registrar un proveedor",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "prov_nombre",
                    "prov_ap_paterno",
                    "prov_ap_mater",
                    "prov_correo_contacto",
                    "prov_telefono",
                    "prov_telefono_agente",
                    "prov_calle",
                    "prov_numero_exterior",
                    "prov_colonia",
                    "prov_ciudad",
                    "prov_estado",
                    "prov_dias_entrega",
                    "prov_credito"
                ],
                properties: [
                    new OA\Property(property: "prov_nombre", type: "string", example: "Carlos"),
                    new OA\Property(property: "prov_ap_paterno", type: "string", example: "González"),
                    new OA\Property(property: "prov_ap_mater", type: "string", example: "López"),
                    new OA\Property(property: "prov_correo_contacto", type: "string", format: "email", example: "proveedor@correo.com"),
                    new OA\Property(property: "prov_telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "prov_telefono_agente", type: "string", example: "7861234568"),
                    new OA\Property(property: "prov_calle", type: "string", example: "Calle Morelos"),
                    new OA\Property(property: "prov_numero_exterior", type: "string", example: "25"),
                    new OA\Property(property: "prov_numero_interior", type: "string", nullable: true, example: "2"),
                    new OA\Property(property: "prov_colonia", type: "string", example: "Centro"),
                    new OA\Property(property: "prov_ciudad", type: "string", example: "Ciudad Hidalgo"),
                    new OA\Property(property: "prov_estado", type: "string", example: "Michoacán"),
                    new OA\Property(property: "prov_dias_entrega", type: "integer", example: 3),
                    new OA\Property(property: "prov_credito", type: "number", example: 15000)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Proveedor registrado correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreProveedorRequest $request)
    {
        $proveedor = Proveedor::create($request->validated());

        return response()->json([
            'mensaje' => 'Proveedor registrado correctamente',
            'data' => new ProveedorResource($proveedor),
        ], 201);
    }

    #[OA\Put(
        path: "/api/proveedores/{proveedor}",
        summary: "Actualizar un proveedor",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "proveedor",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "prov_nombre", type: "string", example: "Carlos"),
                    new OA\Property(property: "prov_ap_paterno", type: "string", example: "González"),
                    new OA\Property(property: "prov_ap_mater", type: "string", example: "López"),
                    new OA\Property(property: "prov_correo_contacto", type: "string", format: "email", example: "proveedor@correo.com"),
                    new OA\Property(property: "prov_telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "prov_telefono_agente", type: "string", example: "7861234568"),
                    new OA\Property(property: "prov_calle", type: "string", example: "Calle Morelos"),
                    new OA\Property(property: "prov_numero_exterior", type: "string", example: "25"),
                    new OA\Property(property: "prov_numero_interior", type: "string", nullable: true, example: "2"),
                    new OA\Property(property: "prov_colonia", type: "string", example: "Centro"),
                    new OA\Property(property: "prov_ciudad", type: "string", example: "Ciudad Hidalgo"),
                    new OA\Property(property: "prov_estado", type: "string", example: "Michoacán"),
                    new OA\Property(property: "prov_dias_entrega", type: "integer", example: 3),
                    new OA\Property(property: "prov_credito", type: "number", example: 15000)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Proveedor actualizado correctamente"),
            new OA\Response(response: 404, description: "Proveedor no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateProveedorRequest $request, Proveedor $proveedor)
    {
        $proveedor->update($request->validated());

        $proveedor->refresh();

        return response()->json([
            'mensaje' => 'Proveedor actualizado correctamente',
            'data' => new ProveedorResource($proveedor),
        ], 200);
    }

    #[OA\Delete(
        path: "/api/proveedores/{proveedor}",
        summary: "Eliminar un proveedor",
        tags: ["Proveedores"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "proveedor",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Proveedor eliminado correctamente"),
            new OA\Response(response: 404, description: "Proveedor no encontrado")
        ]
    )]
    public function destroy(Proveedor $proveedor)
    {
        $proveedor->delete();

        return response()->json([
            'mensaje' => 'Proveedor eliminado correctamente',
        ], 200);
    }
}
