

<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Venta;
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

// Prueba para listar ventas
test('index', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    Venta::factory(3)->create();

    $response = $this->getJson('/api/ventas');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'fecha',
                        'hora',
                        'forma_pago',
                        'id_cliente',
                        'id_empleado',
                        'subtotal',
                        'iva',
                        'total',
                    ]
                ]
            ]
        ]);
});

// Prueba para consultar una venta
test('show', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $venta = Venta::factory()->create();

    $response = $this->getJson('/api/ventas/' . $venta->ven_id_venta);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'fecha',
                    'hora',
                    'forma_pago',
                    'id_cliente',
                    'id_empleado',
                    'subtotal',
                    'iva',
                    'total',
                ]
            ]
        ]);
});

// Prueba para registrar una venta
test('store', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $cliente = Cliente::factory()->create();
    $empleado = Empleado::factory()->create();

    $datos = [
        'ven_fecha' => '2026-11-29',
        'ven_hora' => '12:30:00',
        'ven_forma_pago' => 'Efectivo',
        'ven_id_ciente' => $cliente->cli_id_cliente,
        'ven_id_empleado' => $empleado->emp_id_empleado,
        'ven_subtotal' => 1000,
        'ven_iva' => 160,
        'ven_total' => 1160,
    ];

    $response = $this->postJson('/api/ventas', $datos);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'mensaje',
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('ventas', [
        'ven_forma_pago' => 'Efectivo',
        'ven_total' => 1160,
    ]);
});

// Prueba para actualizar una venta
test('update', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $venta = Venta::factory()->create();

    $response = $this->putJson('/api/ventas/' . $venta->ven_id_venta, [
        'ven_forma_pago' => 'Transferencia',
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

    $this->assertDatabaseHas('ventas', [
        'ven_id_venta' => $venta->ven_id_venta,
        'ven_forma_pago' => 'Transferencia',
    ]);
});

// Prueba para eliminar una venta
test('destroy', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory()->create();
    Empleado::factory()->create();

    $venta = Venta::factory()->create();

    $response = $this->deleteJson('/api/ventas/' . $venta->ven_id_venta);

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseMissing('ventas', [
        'ven_id_venta' => $venta->ven_id_venta,
    ]);
});

// Prueba para consultar una venta inexistente
test('not found', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $response = $this->getJson('/api/ventas/999999');

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});

// Prueba para verificar que no se permita el acceso sin autenticacion
test('unauthorized', function () {

    $response = $this->getJson('/api/ventas');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});
