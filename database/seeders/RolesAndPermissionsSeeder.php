<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        Permission::create(['name' => 'create bookings']);
        Permission::create(['name' => 'delete bookings']);
        Permission::create(['name' => 'view bookings']);

        // Create roles and assign existing permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all()); // admin gets all permissions

        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo(['create bookings', 'view bookings']);
    }
}
