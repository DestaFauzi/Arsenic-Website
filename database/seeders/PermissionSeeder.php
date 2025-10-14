<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            // CRUD Users
            ['name' => 'Lihat Users', 'slug' => 'users.index'],
            ['name' => 'Tambah User', 'slug' => 'users.create'],
            ['name' => 'Edit User', 'slug' => 'users.edit'],
            ['name' => 'Hapus User', 'slug' => 'users.delete'],
            // CRUD Roles
            ['name' => 'Lihat Roles', 'slug' => 'roles.index'],
            ['name' => 'Tambah Role', 'slug' => 'roles.create'],
            ['name' => 'Edit Role', 'slug' => 'roles.edit'],
            ['name' => 'Hapus Role', 'slug' => 'roles.delete'],
            // Permission settings
            ['name' => 'Kelola Permissions', 'slug' => 'permissions.manage'],
            // Dashboard
            ['name' => 'Akses Dashboard', 'slug' => 'dashboard.view'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }
    }
}