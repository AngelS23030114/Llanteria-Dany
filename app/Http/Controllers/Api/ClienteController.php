<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteCollection;
use App\Http\Resources\ClienteResource;
use App\Models\Cliente;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;

class ClienteController extends Controller
{
    #[OA\Get(
        path: "/api/clientes",
        summary: "Obtener todos los clientes",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de clientes"
            )
        ]
    )]
    public function index()
    {
        return new ClienteCollection(
            Cliente::with('ventas')->get()
        );
    }

    #[OA\Get(
        path: "/api/clientes/{cliente}",
        summary: "Obtener un cliente por ID",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Cliente encontrado"),
            new OA\Response(response: 404, description: "Cliente no encontrado")
        ]
    )]
    public function show(Cliente $cliente)
    {
        return new ClienteResource(
            $cliente->load('ventas')
        );
    }

    #[OA\Post(
        path: "/api/clientes",
        summary: "Registrar un cliente",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "cli_nombre",
                    "cli_ap_paterno",
                    "cli_ap_mater",
                    "cli_correo",
                    "cli_contrasena",
                    "cli_telefono",
                    "cli_tipo_cliente",
                    "cli_calle",
                    "cli_numero_exterior",
                    "cli_colonia",
                    "cli_ciudad",
                    "cli_estado"
                ],
                properties: [
                    new OA\Property(property: "cli_nombre", type: "string", example: "Juan"),
                    new OA\Property(property: "cli_ap_paterno", type: "string", example: "Pérez"),
                    new OA\Property(property: "cli_ap_mater", type: "string", example: "García"),
                    new OA\Property(property: "cli_correo", type: "string", format: "email", example: "juan@correo.com"),
                    new OA\Property(property: "cli_contrasena", type: "string", format: "password", example: "Cliente123"),
                    new OA\Property(property: "cli_telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "cli_tipo_cliente", type: "string", example: "Frecuente"),
                    new OA\Property(property: "cli_calle", type: "string", example: "Morelos"),
                    new OA\Property(property: "cli_numero_exterior", type: "string", example: "25"),
                    new OA\Property(property: "cli_numero_interior", type: "string", nullable: true, example: "2"),
                    new OA\Property(property: "cli_colonia", type: "string", example: "Centro"),
                    new OA\Property(property: "cli_ciudad", type: "string", example: "Ciudad Hidalgo"),
                    new OA\Property(property: "cli_estado", type: "string", example: "Michoacán"),
                    new OA\Property(property: "cli_datos_facturacion", type: "string", nullable: true, example: "RFC: PEGJ900101ABC")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Cliente registrado correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Put(
        path: "/api/clientes/{cliente}",
        summary: "Actualizar un cliente",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "cli_nombre", type: "string", example: "Juan"),
                    new OA\Property(property: "cli_ap_paterno", type: "string", example: "Pérez"),
                    new OA\Property(property: "cli_ap_mater", type: "string", example: "García"),
                    new OA\Property(property: "cli_correo", type: "string", format: "email", example: "juan@correo.com"),
                    new OA\Property(property: "cli_contrasena", type: "string", format: "password", example: "Cliente123"),
                    new OA\Property(property: "cli_telefono", type: "string", example: "7861234567"),
                    new OA\Property(property: "cli_tipo_cliente", type: "string", example: "Frecuente"),
                    new OA\Property(property: "cli_calle", type: "string", example: "Morelos"),
                    new OA\Property(property: "cli_numero_exterior", type: "string", example: "25"),
                    new OA\Property(property: "cli_numero_interior", type: "string", nullable: true, example: "2"),
                    new OA\Property(property: "cli_colonia", type: "string", example: "Centro"),
                    new OA\Property(property: "cli_ciudad", type: "string", example: "Ciudad Hidalgo"),
                    new OA\Property(property: "cli_estado", type: "string", example: "Michoacán"),
                    new OA\Property(property: "cli_datos_facturacion", type: "string", nullable: true, example: "RFC: PEGJ900101ABC")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Cliente actualizado correctamente"),
            new OA\Response(response: 404, description: "Cliente no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/clientes/{cliente}",
        summary: "Eliminar un cliente",
        tags: ["Clientes"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "cliente",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Cliente eliminado correctamente"),
            new OA\Response(response: 404, description: "Cliente no encontrado")
        ]
    )]
    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return response()->json([
            'mensaje' => 'Cliente eliminado correctamente',
        ], 200);
    }
}
