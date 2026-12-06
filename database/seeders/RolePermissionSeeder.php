<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Limpiar caché de permisos de Spatie
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Definir permisos por módulo
        $permisos = [
            // Productos
            'productos.ver',
            'productos.crear',
            'productos.editar',
            'productos.eliminar',

            // Proveedores
            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
            'proveedores.eliminar',

            // Clientes
            'clientes.ver',
            'clientes.crear',
            'clientes.editar',
            'clientes.eliminar',

            // Empleados
            'empleados.ver',
            'empleados.crear',
            'empleados.editar',
            'empleados.eliminar',

            // Ventas
            'ventas.ver',
            'ventas.crear',
            'ventas.eliminar',

            // Roles
            'roles.asignar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web'
            ]);
        }

        // 2. Crear roles y asignar permisos
        $roleAdmin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        $roleAdmin->syncPermissions(Permission::all());

        $roleCajero = Role::firstOrCreate([
            'name' => 'cajero',
            'guard_name' => 'web'
        ]);

        $roleCajero->syncPermissions([
            'productos.ver',
            'clientes.ver',
            'clientes.crear',
            'clientes.editar',
            'ventas.ver',
            'ventas.crear',
        ]);

        $roleAlmacenista = Role::firstOrCreate([
            'name' => 'almacenista',
            'guard_name' => 'web'
        ]);

        $roleAlmacenista->syncPermissions([
            'productos.ver',
            'productos.crear',
            'productos.editar',
            'proveedores.ver',
            'proveedores.crear',
            'proveedores.editar',
        ]);

        // 3. Crear o actualizar usuarios

        // Administrador: Gabriel
        $admin = User::updateOrCreate(
            ['email' => 'admin@llanteridany.com'],
            [
                'name' => 'Gabriel Administrador',
                'password' => Hash::make('Password123!')
            ]
        );

        $admin->syncRoles([$roleAdmin]);

        // Cajero
        $cajero = User::updateOrCreate(
            ['email' => 'cajero@llanteridany.com'],
            [
                'name' => 'Angel Cajero',
                'password' => Hash::make('Password123!')
            ]
        );

        $cajero->syncRoles([$roleCajero]);

        // Almacenista
        $almacenista = User::updateOrCreate(
            ['email' => 'almacen@llanteridany.com'],
            [
                'name' => 'Yahir Almacenista',
                'password' => Hash::make('Password123!')
            ]
        );

        $almacenista->syncRoles([$roleAlmacenista]);

        // Limpiar nuevamente la caché
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}