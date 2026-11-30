
<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Symfony\Component\HttpFoundation\Response;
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

// Prueba para listar empleados
test('index', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    Empleado::factory(3)->create();

    $response = $this->getJson('/api/empleados');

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
                        'correo',
                        'telefono',
                        'telefono_emergencia',
                        'fecha_ingreso',
                    ]
                ]
            ]
        ]);
});

// Prueba para consultar un empleado
test('show', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $empleado = Empleado::factory()->create();

    $response = $this->getJson('/api/empleados/' . $empleado->emp_id_empleado);

    $response->assertStatus(Response::HTTP_OK)
        ->assertJsonStructure([
            'data' => [
                'id',
                'tipo',
                'atributos' => [
                    'nombre',
                    'apellido_paterno',
                    'apellido_materno',
                    'correo',
                    'telefono',
                    'telefono_emergencia',
                    'fecha_ingreso',
                ]
            ]
        ]);
});

// Prueba para registrar un empleado
test('store', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $datos = [
        'emp_nombre' => 'Carlos',
        'emp_ap_paterno' => 'Perez',
        'emp_ap_mater' => 'Lopez',
        'emp_correo' => 'carlosprueba@test.com',
        'emp_contrasena' => 'password123',
        'emp_telefono' => '4431234567',
        'emp_telefono_emergencia' => '4437654321',
        'emp_fecha_ingreso' => '2026-01-15',
    ];

    $response = $this->postJson('/api/empleados', $datos);

    $response->assertStatus(Response::HTTP_CREATED)
        ->assertJsonStructure([
            'mensaje',
            'data' => [
                'id',
                'tipo',
                'atributos',
            ]
        ]);

    $this->assertDatabaseHas('empleados', [
        'emp_correo' => 'carlosprueba@test.com',
        'emp_nombre' => 'Carlos',
    ]);
});

// Prueba para actualizar un empleado
test('update', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $empleado = Empleado::factory()->create();

    $response = $this->putJson('/api/empleados/' . $empleado->emp_id_empleado, [
        'emp_nombre' => 'Roberto',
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

    $this->assertDatabaseHas('empleados', [
        'emp_id_empleado' => $empleado->emp_id_empleado,
        'emp_nombre' => 'Roberto',
    ]);
});

// Prueba para eliminar un empleado
test('destroy', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $empleado = Empleado::factory()->create();

    $response = $this->deleteJson('/api/empleados/' . $empleado->emp_id_empleado);

    $response->assertStatus(Response::HTTP_OK);

    $this->assertDatabaseMissing('empleados', [
        'emp_id_empleado' => $empleado->emp_id_empleado,
    ]);
});

// Prueba para consultar un empleado inexistente
test('not found', function () {

    Sanctum::actingAs($this->usuarioAdmin);

    $response = $this->getJson('/api/empleados/999999');

    $response->assertStatus(Response::HTTP_NOT_FOUND);
});

// Prueba para verificar que no se permita el acceso sin autenticacion
test('unauthorized', function () {

    $response = $this->getJson('/api/empleados');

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
