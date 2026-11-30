<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Database\Seeders\RolesAndPermissionsSeeder;

uses(RefreshDatabase::class);
uses(WithFaker::class);

beforeEach(function () {

    $this->seed(RolesAndPermissionsSeeder::class);

    $this->usuarioAdmin = User::factory()->create();
    $this->usuarioAdmin->assignRole('Administrador');

});

// Prueba para listar productos
test('index', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Producto::factory(3)->create();

    $response = $this->getJson('/api/productos');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'marca',
                        'subtipo',
                        'medida',
                        'precio_sin_iva',
                        'iva',
                        'precio_publico',
                        'stock',
                        'descuento_1',
                        'descuento_2',
                        'descuento_3',
                        'id_proveedor',
                    ]
                ]
            ]
        ]);
});

// Prueba para consultar un producto
test('show', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $producto = Producto::factory()->create();

    $response = $this->getJson('/api/productos/' . $producto->prod_id_producto);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'marca',
                    'subtipo',
                    'medida',
                    'precio_sin_iva',
                    'iva',
                    'precio_publico',
                    'stock',
                    'descuento_1',
                    'descuento_2',
                    'descuento_3',
                    'id_proveedor',
                ]
            ]
        ]);
});

// Prueba para registrar un producto
test('store', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $proveedor = Proveedor::factory()->create();

    $datos = [
        'prod_marca' => 'Michelin',
        'prod_subtipo' => 'Radial',
        'prod_medida' => '205/55 R16',
        'prod_precio_sin_iva' => 1500,
        'prod_iva' => 240,
        'prod_precio_publico' => 1740,
        'prod_stock' => 20,
        'prod_descuento_1' => 5,
        'prod_descuento_2' => 2,
        'prod_descuento_3' => 0,
        'prod_id_proveedor' => $proveedor->prov_id_proveedor,
    ];

    $response = $this->postJson('/api/productos', $datos);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'mensaje',
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('productos', [
        'prod_marca' => 'Michelin',
        'prod_medida' => '205/55 R16',
    ]);
});

// Prueba para actualizar un producto
test('update', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $producto = Producto::factory()->create();

    $response = $this->putJson('/api/productos/' . $producto->prod_id_producto, [
        'prod_marca' => 'Continental',
    ]);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'mensaje',
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('productos', [
        'prod_id_producto' => $producto->prod_id_producto,
        'prod_marca' => 'Continental',
    ]);
});

// Prueba para eliminar un producto
test('destroy', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $producto = Producto::factory()->create();

    $response = $this->deleteJson('/api/productos/' . $producto->prod_id_producto);

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseMissing('productos', [
        'prod_id_producto' => $producto->prod_id_producto,
    ]);
});

// Prueba para consultar un producto inexistente
test('not found', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $response = $this->getJson('/api/productos/999999');

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});

// Prueba para verificar que no se permita el acceso sin autenticacion
test('unauthorized', function () {

    $response = $this->getJson('/api/productos');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});

// Prueba para verificar que el empleado puede consultar productos
test('empleado puede consultar productos', function () {

    $empleado = User::factory()->create();
    $empleado->assignRole('Empleado');

    Sanctum::actingAs($empleado);

    $response = $this->getJson('/api/productos');

    $response->assertStatus(Response::HTTP_OK);
});

// Prueba para verificar que el empleado no puede crear productos
test('empleado no puede crear productos', function () {

    $empleado = User::factory()->create();
    $empleado->assignRole('Empleado');

    Sanctum::actingAs($empleado);

    $response = $this->postJson('/api/productos', []);

    $response->assertStatus(Response::HTTP_FORBIDDEN);
});

