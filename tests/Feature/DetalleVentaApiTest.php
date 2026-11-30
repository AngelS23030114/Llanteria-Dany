

<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use App\Models\DetalleVenta;
use App\Models\Venta;
use App\Models\Producto;
use App\Models\Cliente;
use App\Models\Empleado;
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

// Prueba para listar detalles de ventas
test('index', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    DetalleVenta::factory(3)->create();

    $response = $this->getJson('/api/detalle-ventas');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'id_venta',
                        'id_producto',
                        'precio',
                        'iva',
                        'cantidad',
                    ]
                ]
            ]
        ]);
});

// Prueba para consultar un detalle de venta
test('show', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $detalle = DetalleVenta::factory()->create();

    $response = $this->getJson('/api/detalle-ventas/' . $detalle->det_ven_id_detalle_vent);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'id_venta',
                    'id_producto',
                    'precio',
                    'iva',
                    'cantidad',
                ]
            ]
        ]);
});

// Prueba para registrar un detalle de venta
test('store', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $venta = Venta::factory()->create();
    $producto = Producto::factory()->create();

    $datos = [
        'det_ven_id_venta' => $venta->ven_id_venta,
        'det_ven_id_producto' => $producto->prod_id_producto,
        'det_ven_precio' => 1500,
        'det_ven_iva' => 240,
        'det_ven_cantidad' => 2,
    ];

    $response = $this->postJson('/api/detalle-ventas', $datos);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'mensaje',
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('detalle_ventas', [
        'det_ven_id_venta' => $venta->ven_id_venta,
        'det_ven_id_producto' => $producto->prod_id_producto,
        'det_ven_cantidad' => 2,
    ]);
});

// Prueba para actualizar un detalle de venta
test('update', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $detalle = DetalleVenta::factory()->create();

    $response = $this->putJson('/api/detalle-ventas/' . $detalle->det_ven_id_detalle_vent, [
        'det_ven_cantidad' => 5,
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

    $this->assertDatabaseHas('detalle_ventas', [
        'det_ven_id_detalle_vent' => $detalle->det_ven_id_detalle_vent,
        'det_ven_cantidad' => 5,
    ]);
});

// Prueba para eliminar un detalle de venta
test('destroy', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $detalle = DetalleVenta::factory()->create();

    $response = $this->deleteJson('/api/detalle-ventas/' . $detalle->det_ven_id_detalle_vent);

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseMissing('detalle_ventas', [
        'det_ven_id_detalle_vent' => $detalle->det_ven_id_detalle_vent,
    ]);
});

// Prueba para consultar un detalle inexistente
test('not found', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $response = $this->getJson('/api/detalle-ventas/999999');

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});

// Prueba para verificar que no se permita el acceso sin autenticacion
test('unauthorized', function () {

    $response = $this->getJson('/api/detalle-ventas');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});
