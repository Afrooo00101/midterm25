<?php
// database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Reset cached roles and permissions
        Artisan::call('cache:clear');

        // Create permissions
        $permissions = [
            'edit products',
            'view customers',
            'manage employees',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $customerRole = Role::firstOrCreate(['name' => 'Customer']);
        $employeeRole = Role::firstOrCreate(['name' => 'Employee']);
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);

        // Assign permissions to roles
        $employeeRole->givePermissionTo(['edit products', 'view customers']);
        $adminRole->givePermissionTo(Permission::all());

        // Create admin user if not exists
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => bcrypt('password'),
                'credit' => 0,
            ]
        );
        $admin->syncRoles(['Admin']);
    }
}