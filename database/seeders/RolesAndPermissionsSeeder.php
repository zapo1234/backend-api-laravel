<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Permissions
        Permission::create(['name' => 'create products']);
        Permission::create(['name' => 'view products']);
        Permission::create(['name' => 'update products']);

        // Rôles
        $role = Role::create(['name' => 'admin']);   // Peut créer, voir et modifier
        $supply = Role::create(['name' => 'supply']); // Peut seulement voir

        // Assigner permissions aux rôles
        $role->givePermissionTo(['create products', 'view products', 'update products']);
        $supply->givePermissionTo(['view products']);
    }
}
