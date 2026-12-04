<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductoRequest;
use App\Http\Requests\UpdateProductoRequest;
use App\Http\Resources\ProductoCollection;
use App\Http\Resources\ProductoResource;
use App\Models\Producto;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use OpenApi\Attributes as OA;

class ProductoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:ver-productos', only: ['index', 'show']),
            new Middleware('permission:crear-productos', only: ['store']),
            new Middleware('permission:editar-productos', only: ['update']),
            new Middleware('permission:eliminar-productos', only: ['destroy']),
        ];
    }

    #[OA\Get(
        path: "/api/productos",
        summary: "Obtener todos los productos",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: "Lista de productos"
            )
        ]
    )]
    public function index()
    {
        return new ProductoCollection(
            Producto::with('proveedor')->get()
        );
    }

    #[OA\Get(
        path: "/api/productos/{producto}",
        summary: "Obtener un producto por ID",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "producto",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: "Producto encontrado"
            ),
            new OA\Response(
                response: 404,
                description: "Producto no encontrado"
            )
        ]
    )]
    public function show(Producto $producto)
    {
        return new ProductoResource(
            $producto->load('proveedor')
        );
    }

    #[OA\Post(
        path: "/api/productos",
        summary: "Registrar un producto",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: [
                    "prod_marca",
                    "prod_subtipo",
                    "prod_medida",
                    "prod_precio_sin_iva",
                    "prod_iva",
                    "prod_precio_publico",
                    "prod_stock",
                    "prod_id_proveedor"
                ],
                properties: [
                    new OA\Property(property: "prod_marca", type: "string", example: "Michelin"),
                    new OA\Property(property: "prod_subtipo", type: "string", example: "Deportivo"),
                    new OA\Property(property: "prod_medida", type: "string", example: "205/55 R16"),
                    new OA\Property(property: "prod_precio_sin_iva", type: "number", example: 1500),
                    new OA\Property(property: "prod_iva", type: "number", example: 240),
                    new OA\Property(property: "prod_precio_publico", type: "number", example: 1740),
                    new OA\Property(property: "prod_stock", type: "integer", example: 20),
                    new OA\Property(property: "prod_descuento_1", type: "number", example: 5),
                    new OA\Property(property: "prod_descuento_2", type: "number", example: 10),
                    new OA\Property(property: "prod_descuento_3", type: "number", example: 15),
                    new OA\Property(property: "prod_id_proveedor", type: "integer", example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Producto registrado correctamente"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function store(StoreProductoRequest $request)
    {
        $producto = Producto::create($request->validated());

        return response()->json([
            'mensaje' => 'Producto registrado correctamente',
            'data' => new ProductoResource($producto),
        ], 201);
    }

    #[OA\Put(
        path: "/api/productos/{producto}",
        summary: "Actualizar un producto",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "producto",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: "prod_marca", type: "string", example: "Michelin"),
                    new OA\Property(property: "prod_subtipo", type: "string", example: "Deportivo"),
                    new OA\Property(property: "prod_medida", type: "string", example: "205/55 R16"),
                    new OA\Property(property: "prod_precio_sin_iva", type: "number", example: 1500),
                    new OA\Property(property: "prod_iva", type: "number", example: 240),
                    new OA\Property(property: "prod_precio_publico", type: "number", example: 1740),
                    new OA\Property(property: "prod_stock", type: "integer", example: 20),
                    new OA\Property(property: "prod_descuento_1", type: "number", example: 5),
                    new OA\Property(property: "prod_descuento_2", type: "number", example: 10),
                    new OA\Property(property: "prod_descuento_3", type: "number", example: 15),
                    new OA\Property(property: "prod_id_proveedor", type: "integer", example: 1)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 200, description: "Producto actualizado correctamente"),
            new OA\Response(response: 404, description: "Producto no encontrado"),
            new OA\Response(response: 422, description: "Error de validación")
        ]
    )]
    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $producto->update($request->validated());

        return response()->json([
            'mensaje' => 'Producto actualizado correctamente',
            'data' => new ProductoResource($producto),
        ], 200);
    }

    #[OA\Delete(
        path: "/api/productos/{producto}",
        summary: "Eliminar un producto",
        tags: ["Productos"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(
                name: "producto",
                in: "path",
                required: true,
                schema: new OA\Schema(type: "integer")
            )
        ],
        responses: [
            new OA\Response(response: 200, description: "Producto eliminado correctamente"),
            new OA\Response(response: 404, description: "Producto no encontrado")
        ]
    )]
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return response()->json([
            'mensaje' => 'Producto eliminado correctamente',
        ], 200);
    }
}
