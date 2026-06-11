<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        Menu::truncate();

        $menus = [
            // Tanpa group — top level, tanpa permission (semua user login bisa akses)
            ['name' => 'Dashboard',     'icon' => 'bx-home-circle',   'path' => '/',                  'group' => null,                   'permission' => null,              'status' => 'Active',   'order' => 1],

            // Group: User Management
            ['name' => 'User List',     'icon' => 'bx-group',         'path' => '/users',             'group' => 'User',                 'permission' => 'userpage',        'status' => 'Active',   'order' => 2],

            // Group: Roles & Permissions
            ['name' => 'Roles',         'icon' => 'bx-check-shield',  'path' => '/roles',             'group' => 'Roles & Permissions',  'permission' => 'rolespage',       'status' => 'Active',   'order' => 3],
            ['name' => 'Permissions',   'icon' => 'bx-key',           'path' => '/permissions',       'group' => 'Roles & Permissions',  'permission' => 'permissionspage', 'status' => 'Active',   'order' => 4],

            // Group: Account Settings — tanpa permission (semua user login)
            ['name' => 'Account',       'icon' => 'bx-user',          'path' => '/account',           'group' => 'Account Settings',     'permission' => null,              'status' => 'Active',   'order' => 5],
            ['name' => 'List Menu',     'icon' => 'bx-menu',          'path' => '/account/list-menu', 'group' => 'Account Settings',     'permission' => 'menupage',        'status' => 'Active',   'order' => 6],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
