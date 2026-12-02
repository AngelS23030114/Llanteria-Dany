

<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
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

// Prueba para listar proveedores
test('index', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Proveedor::factory(3)->create();

    $response = $this->getJson('/api/proveedores');

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonCount(3, 'data')
        ->assertJsonStructure([
            'data' => [
                [
                    'id',
                    'tipo',
                    'atributos' => [
                        'nombre',
                        'apellido_paterno',
                        'apellido_materno',
                        'correo_contacto',
                        'telefono',
                        'telefono_agente',
                        'calle',
                        'numero_exterior',
                        'numero_interior',
                        'colonia',
                        'ciudad',
                        'estado',
                        'dias_entrega',
                        'credito',
                    ]
                ]
            ]
        ]);
});

// Prueba para consultar un proveedor
test('show', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $proveedor = Proveedor::factory()->create();

    $response = $this->getJson('/api/proveedores/' . $proveedor->prov_id_proveedor);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'nombre',
                    'apellido_paterno',
                    'apellido_materno',
                    'correo_contacto',
                    'telefono',
                    'telefono_agente',
                    'calle',
                    'numero_exterior',
                    'numero_interior',
                    'colonia',
                    'ciudad',
                    'estado',
                    'dias_entrega',
                    'credito',
                ]
            ]
        ]);
});

// Prueba para registrar un proveedor
test('store', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $datos = [
        'prov_nombre' => 'Michelin',
        'prov_ap_paterno' => 'Perez',
        'prov_ap_mater' => 'Lopez',
        'prov_correo_contacto' => 'michelin@test.com',
        'prov_telefono' => '4431234567',
        'prov_telefono_agente' => '4437654321',
        'prov_calle' => 'Calle Principal',
        'prov_numero_exterior' => '25',
        'prov_numero_interior' => null,
        'prov_colonia' => 'Centro',
        'prov_ciudad' => 'Ciudad Hidalgo',
        'prov_estado' => 'Michoacan',
        'prov_dias_entrega' => 3,
        'prov_credito' => 15000,
    ];

    $response = $this->postJson('/api/proveedores', $datos);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'mensaje',
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('proveedores', [
        'prov_nombre' => 'Michelin',
        'prov_correo_contacto' => 'michelin@test.com',
    ]);
});

// Prueba para actualizar un proveedor
test('update', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $proveedor = Proveedor::factory()->create();

    $response = $this->putJson('/api/proveedores/' . $proveedor->prov_id_proveedor, [
        'prov_nombre' => 'Continental',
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

    $this->assertDatabaseHas('proveedores', [
        'prov_id_proveedor' => $proveedor->prov_id_proveedor,
        'prov_nombre' => 'Continental',
    ]);
});

// Prueba para eliminar un proveedor
test('destroy', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $proveedor = Proveedor::factory()->create();

    $response = $this->deleteJson('/api/proveedores/' . $proveedor->prov_id_proveedor);

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseMissing('proveedores', [
        'prov_id_proveedor' => $proveedor->prov_id_proveedor,
    ]);
});

// Prueba para consultar un proveedor inexistente
test('not found', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $response = $this->getJson('/api/proveedores/999999');

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});

// Prueba para verificar que no se permita el acceso sin autenticacion
test('unauthorized', function () {

    $response = $this->getJson('/api/proveedores');

    $response->assertStatus(Response::HTTP_UNAUTHORIZED);
});
