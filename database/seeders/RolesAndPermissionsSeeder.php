<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permisos = [
            'ver-clientes',
            'crear-clientes',
            'editar-clientes',
            'eliminar-clientes',

            'ver-empleados',
            'crear-empleados',
            'editar-empleados',
            'eliminar-empleados',

            'ver-productos',
            'crear-productos',
            'editar-productos',
            'eliminar-productos',

            'ver-proveedores',
            'crear-proveedores',
            'editar-proveedores',
            'eliminar-proveedores',

            'ver-ventas',
            'crear-ventas',
            'editar-ventas',
            'eliminar-ventas',

            'ver-detalle-ventas',
            'crear-detalle-ventas',
            'editar-detalle-ventas',
            'eliminar-detalle-ventas',
        ];

        foreach ($permisos as $permiso) {
            Permission::firstOrCreate([
                'name' => $permiso,
                'guard_name' => 'web'
            ]);
        }

        $administrador = Role::firstOrCreate([
            'name' => 'Administrador',
            'guard_name' => 'web'
        ]);

        $empleado = Role::firstOrCreate([
            'name' => 'Empleado',
            'guard_name' => 'web'
        ]);

        // El administrador tendrá todos los permisos
        $administrador->syncPermissions($permisos);

        // El empleado tendrá permisos limitados
        $empleado->syncPermissions([
            'ver-clientes',
            'crear-clientes',
            'ver-productos',
            'ver-proveedores',
            'ver-ventas',
            'crear-ventas',
            'ver-detalle-ventas',
            'crear-detalle-ventas',
        ]);
    }
}