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
        // Limpiar caché de permisos
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // 1. Definir permisos
        $permisos = [
            // Productos
            'ver-productos',
            'crear-productos',
            'editar-productos',
            'eliminar-productos',

            // Proveedores
            'ver-proveedores',
            'crear-proveedores',
            'editar-proveedores',
            'eliminar-proveedores',

            // Clientes
            'ver-clientes',
            'crear-clientes',
            'editar-clientes',
            'eliminar-clientes',

            // Empleados
            'ver-empleados',
            'crear-empleados',
            'editar-empleados',
            'eliminar-empleados',

            // Ventas
            'ver-ventas',
            'crear-ventas',
            'editar-ventas',
            'eliminar-ventas',

            // Detalle de ventas
            'ver-detalle-ventas',
            'crear-detalle-ventas',
            'editar-detalle-ventas',
            'eliminar-detalle-ventas',

            // Roles
            'roles.asignar',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web',
            ]);
        }

        // 2. Crear roles
        $roleAdmin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web',
        ]);

        // Administrador tiene todos los permisos
        $roleAdmin->syncPermissions(
            Permission::where('guard_name', 'web')->get()
        );

        $roleCajero = Role::firstOrCreate([
            'name' => 'cajero',
            'guard_name' => 'web',
        ]);

        $roleCajero->syncPermissions([
            'ver-productos',
            'ver-clientes',
            'crear-clientes',
            'editar-clientes',
            'ver-ventas',
            'crear-ventas',
        ]);

        $roleAlmacenista = Role::firstOrCreate([
            'name' => 'almacenista',
            'guard_name' => 'web',
        ]);

        $roleAlmacenista->syncPermissions([
            'ver-productos',
            'crear-productos',
            'editar-productos',
            'ver-proveedores',
            'crear-proveedores',
            'editar-proveedores',
        ]);

        // 3. Crear o actualizar usuarios

        // Administrador: Gabriel
        $admin = User::updateOrCreate(
            ['email' => 'admin@llanteridany.com'],
            [
                'name' => 'Gabriel Administrador',
                'password' => Hash::make('Password123!'),
            ]
        );

        $admin->syncRoles([$roleAdmin]);

        // Cajero
        $cajero = User::updateOrCreate(
            ['email' => 'cajero@llanteridany.com'],
            [
                'name' => 'Angel Cajero',
                'password' => Hash::make('Password123!'),
            ]
        );

        $cajero->syncRoles([$roleCajero]);

        // Almacenista
        $almacenista = User::updateOrCreate(
            ['email' => 'almacen@llanteridany.com'],
            [
                'name' => 'Yahir Almacenista',
                'password' => Hash::make('Password123!'),
            ]
        );

        $almacenista->syncRoles([$roleAlmacenista]);

        // Limpiar caché nuevamente
        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}
