<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDetalleVentaRequest;
use App\Http\Requests\UpdateDetalleVentaRequest;
use App\Http\Resources\DetalleVentaCollection;
use App\Http\Resources\DetalleVentaResource;
use App\Models\DetalleVenta;
use OpenApi\Attributes as OA;

class DetalleVentaController extends Controller
{
    #[OA\Get(
        path: "/api/detalle-ventas",
        summary: "Obtener todos los detalles de ventas",
        tags: ["Detalle de ventas"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de detalles de ventas"
            )
        ]
    )]
    public function index()
    {
        return new DetalleVentaCollection(
            DetalleVenta::with('venta', 'producto')->get()
        );
    }

    #[OA\Get(
        path: "/api/detalle-ventas/{detalle_venta}",
        summary: "Obtener un detalle de venta por ID",
        tags: ["Detalle de ventas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detalle_venta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Detalle de venta encontrado"),
            new OA\Response(response: 404, description: "Detalle de venta no encontrado")
        ]
    )]
    public function show(DetalleVenta $detalle_venta)
    {
        return new DetalleVentaResource(
            $detalle_venta->load('venta', 'producto')
        );
    }

    #[OA\Post(
        path: "/api/detalle-ventas",
        summary: "Registrar un detalle de venta",
        tags: ["Detalle de ventas"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "det_ven_id_venta",
                    "det_ven_id_producto",
                    "det_ven_precio",
                    "det_ven_iva",
                    "det_ven_cantidad"
                ],
                properties: [
                    new OA\Property(
                        property: "det_ven_id_venta",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "det_ven_id_producto",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "det_ven_precio",
                        type: "number",
                        example: 1500
                    ),
                    new OA\Property(
                        property: "det_ven_iva",
                        type: "number",
                        example: 240
                    ),
                    new OA\Property(
                        property: "det_ven_cantidad",
                        type: "integer",
                        example: 2
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Detalle de venta registrado correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Put(
        path: "/api/detalle-ventas/{detalle_venta}",
        summary: "Actualizar un detalle de venta",
        tags: ["Detalle de ventas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detalle_venta",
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
                        property: "det_ven_id_venta",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "det_ven_id_producto",
                        type: "integer",
                        example: 1
                    ),
                    new OA\Property(
                        property: "det_ven_precio",
                        type: "number",
                        example: 1500
                    ),
                    new OA\Property(
                        property: "det_ven_iva",
                        type: "number",
                        example: 240
                    ),
                    new OA\Property(
                        property: "det_ven_cantidad",
                        type: "integer",
                        example: 2
                    )
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Detalle de venta actualizado correctamente"),
            new OA\Response(response: 404, description: "Detalle de venta no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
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

    #[OA\Delete(
        path: "/api/detalle-ventas/{detalle_venta}",
        summary: "Eliminar un detalle de venta",
        tags: ["Detalle de ventas"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "detalle_venta",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Detalle de venta eliminado correctamente"),
            new OA\Response(response: 404, description: "Detalle de venta no encontrado")
        ]
    )]
    public function destroy(DetalleVenta $detalle_venta)
    {
        $detalle_venta->delete();

        return response()->json([
            'mensaje' => 'Detalle de venta eliminado correctamente',
        ], 200);
    }
}


