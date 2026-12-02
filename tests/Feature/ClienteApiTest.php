<?php

use App\Models\Cliente;
use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;

uses(RefreshDatabase::class);
uses(WithFaker::class);

beforeEach(function () {
    $this->seed(RolesAndPermissionsSeeder::class);

    $this->usuarioAdmin = User::factory()->create();
    $this->usuarioAdmin->assignRole('Administrador');
});

// Prueba para listar clientes
test('index', function () {
    Sanctum::actingAs($this->usuarioAdmin);

    Cliente::factory(3)->create();

    $response = $this->getJson('/api/clientes');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonMissingPath('data.0.cli_contrasena')
        ->assertJsonStructure([
            'data' => [
                [
                    'cli_id_cliente',
                    'cli_nombre',
                    'cli_ap_paterno',
                    'cli_ap_mater',
                    'cli_correo',
                ],
            ],
        ]);
});

// Prueba para consultar un cliente
test('show', function () {
    Sanctum::actingAs($this->usuarioAdmin);

    $cliente = Cliente::factory()->create();

    $response = $this->getJson('/api/clientes/' . $cliente->cli_id_cliente);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonMissingPath('data.cli_contrasena')
        ->assertJsonStructure([
            'data' => [
                'cli_id_cliente',
                'cli_nombre',
                'cli_ap_paterno',
                'cli_ap_mater',
                'cli_correo',
            ],
        ]);
});

// Prueba para registrar un cliente
test('store', function () {
    Sanctum::actingAs($this->usuarioAdmin);

    $datos = [
        'cli_nombre' => 'Juan',
        'cli_ap_paterno' => 'Perez',
        'cli_ap_mater' => 'Lopez',
        'cli_correo' => 'juanprueba@test.com',
        'cli_contrasena' => 'password123',
        'cli_telefono' => '1234567890',
        'cli_tipo_cliente' => 'A',
        'cli_calle' => 'Calle Principal',
        'cli_numero_exterior' => '25',
        'cli_numero_interior' => null,
        'cli_colonia' => 'Centro',
        'cli_ciudad' => 'Ciudad Hidalgo',
        'cli_estado' => 'Michoacan',
        'cli_datos_facturacion' => null,
    ];

    $response = $this->postJson('/api/clientes', $datos);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'mensaje',
            'data',
        ]);

    $this->assertDatabaseHas('clientes', [
        'cli_correo' => 'juanprueba@test.com',
        'cli_nombre' => 'Juan',
    ]);
});

// Prueba para actualizar un cliente
test('update', function () {
    Sanctum::actingAs($this->usuarioAdmin);

    $cliente = Cliente::factory()->create();

    $response = $this->putJson('/api/clientes/' . $cliente->cli_id_cliente, [
        'cli_nombre' => 'Carlos',
    ]);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'mensaje',
            'data',
        ]);

    $this->assertDatabaseHas('clientes', [
        'cli_id_cliente' => $cliente->cli_id_cliente,
        'cli_nombre' => 'Carlos',
    ]);
});

// Prueba para eliminar un cliente
test('destroy', function () {
    Sanctum::actingAs($this->usuarioAdmin);

    $cliente = Cliente::factory()->create();

    $response = $this->deleteJson('/api/clientes/' . $cliente->cli_id_cliente);

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseMissing('clientes', [
        'cli_id_cliente' => $cliente->cli_id_cliente,
    ]);
});

// Prueba para consultar un cliente inexistente
test('not found', function () {
    Sanctum::actingAs($this->usuarioAdmin);

    $response = $this->getJson('/api/clientes/999999');

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});

// Prueba para verificar que no se permita el acceso sin autenticacion
test('unauthorized', function () {
    $response = $this->getJson('/api/clientes');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});

