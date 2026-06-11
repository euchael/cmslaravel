<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Core system permissions — sesuai menu yang ada
        $corePermissions = [
            'userpage',
            'rolespage',
            'permissionspage',
            'menupage',
        ];

        foreach ($corePermissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Role Administrator — dapat semua core permission
        $adminRole = Role::firstOrCreate(['name' => 'Administrator']);
        $adminRole->syncPermissions(Permission::all());

        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@sneat.test'],
            [
                'name'              => 'Super Admin',
                'first_name'        => 'Super',
                'last_name'         => 'Admin',
                'password'          => bcrypt('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);
    }
}
