<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Http\Resources\VentaCollection;
use App\Http\Resources\VentaResource;
use App\Models\Venta;
use OpenApi\Attributes as OA;

class VentaController extends Controller
{
    #[OA\Get(
        path: "/api/ventas",
        summary: "Obtener todas las ventas",
        tags: ["Ventas"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de ventas"
            )
        ]
    )]
    public function index()
    {
        return new VentaCollection(
            Venta::with('cliente', 'empleado', 'detalles.producto')->get()
        );
    }

    #[OA\Get(
        path: "/api/ventas/{venta}",
        summary: "Obtener una venta por ID",
        tags: ["Ventas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "venta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Venta encontrada"),
            new OA\Response(response: 404, description: "Venta no encontrada")
        ]
    )]
    public function show(Venta $venta)
    {
        return new VentaResource(
            $venta->load('cliente', 'empleado', 'detalles.producto')
        );
    }

    #[OA\Post(
        path: "/api/ventas",
        summary: "Registrar una venta",
        tags: ["Ventas"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "ven_fecha",
                    "ven_hora",
                    "ven_forma_pago",
                    "ven_id_ciente",
                    "ven_id_empleado",
                    "ven_subtotal",
                    "ven_iva",
                    "ven_total"
                ],
                properties: [
                    new OA\Property(
                        property: "ven_fecha",
                        type: "string",
                        format: "date",
                        example: "2026-12-02"
                    ),
                    new OA\Property(
                        property: "ven_hora",
                        type: "string",
                        example: "14:30:00"
                    ),
                    new OA\Property(
                        property: "ven_forma_pago",
                        type: "string",
                        example: "Efectivo"
                    ),
                    new OA\Property(
                        property: "ven_id_ciente",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "ven_id_empleado",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "ven_subtotal",
                        type: "number",
                        example: 1500
                    ),
                    new OA\Property(
                        property: "ven_iva",
                        type: "number",
                        example: 240
                    ),
                    new OA\Property(
                        property: "ven_total",
                        type: "number",
                        example: 1740
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Venta registrada correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Put(
        path: "/api/ventas/{venta}",
        summary: "Actualizar una venta",
        tags: ["Ventas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "venta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(
                        property: "ven_fecha",
                        type: "string",
                        format: "date",
                        example: "2026-12-02"
                    ),
                    new OA\Property(
                        property: "ven_hora",
                        type: "string",
                        example: "14:30:00"
                    ),
                    new OA\Property(
                        property: "ven_forma_pago",
                        type: "string",
                        example: "Efectivo"
                    ),
                    new OA\Property(
                        property: "ven_id_ciente",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "ven_id_empleado",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "ven_subtotal",
                        type: "number",
                        example: 1500
                    ),
                    new OA\Property(
                        property: "ven_iva",
                        type: "number",
                        example: 240
                    ),
                    new OA\Property(
                        property: "ven_total",
                        type: "number",
                        example: 1740
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Venta actualizada correctamente"),
            new OA\Response(response: 404, description: "Venta no encontrada"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/ventas/{venta}",
        summary: "Eliminar una venta",
        tags: ["Ventas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "venta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Venta eliminada correctamente"),
            new OA\Response(response: 404, description: "Venta no encontrada")
        ]
    )]
    public function destroy(Venta $venta)
    {
        $venta->delete();

        return response()->json([
            'mensaje' => 'Venta eliminada correctamente',
        ], 200);
    }
}
