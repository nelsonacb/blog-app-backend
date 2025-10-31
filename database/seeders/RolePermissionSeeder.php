<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset permissions cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create user permissions
        $userPermissions = [
            'ver usuarios',
            'crear usuarios',
            'editar usuarios',
            'eliminar usuarios',
        ];

        foreach ($userPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create post permissions
        $postPermissions = [
            'ver posts',
            'crear posts',
            'editar posts',
            'eliminar posts',
        ];

        foreach ($postPermissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create super-admin role with all permissions
        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin']);
        $allPermissions = Permission::all();
        $superAdminRole->syncPermissions($allPermissions);

        // Create a user role with post permissions only
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $userRole->syncPermissions($postPermissions);
    }
}
