<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'create passwords',
            'edit passwords',
            'delete passwords',
            'view passwords',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 🔥 SUPER ADMIN - Full system access
        $superAdmin = Role::firstOrCreate(['name' => 'SuperAdmin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Admin - All permissions inside tenant
        $admin = Role::firstOrCreate(['name' => 'Admin']);
        $admin->givePermissionTo($permissions);

        // Editor - Only edit, delete, view
        $editor = Role::firstOrCreate(['name' => 'Editor']);
        $editor->givePermissionTo([
            'edit passwords',
            'delete passwords',
            'view passwords',
        ]);

        // Viewer - View and create
        $viewer = Role::firstOrCreate(['name' => 'Viewer']);
        $viewer->givePermissionTo([
            'view passwords',
            'create passwords',
        ]);

        // User - Basic
        $user = Role::firstOrCreate(['name' => 'User']);
        $user->givePermissionTo([
            'create passwords',
            'view passwords',
        ]);
    }
}