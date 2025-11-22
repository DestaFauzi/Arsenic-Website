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
            // Blog Settings
            ['name' => 'Kelola Pengaturan Blog', 'slug' => 'blog.settings'],
            // Blog CRUD
            ['name' => 'Lihat Blog', 'slug' => 'blog.index'],
            ['name' => 'Tambah Blog', 'slug' => 'blog.create'],
            ['name' => 'Edit Blog', 'slug' => 'blog.edit'],
            ['name' => 'Hapus Blog', 'slug' => 'blog.delete'],
            // Blog Categories CRUD
            ['name' => 'Lihat Kategori Blog', 'slug' => 'blog.categories.index'],
            ['name' => 'Tambah Kategori Blog', 'slug' => 'blog.categories.create'],
            ['name' => 'Edit Kategori Blog', 'slug' => 'blog.categories.edit'],
            ['name' => 'Hapus Kategori Blog', 'slug' => 'blog.categories.delete'],
            // Services CRUD
            ['name' => 'Lihat Services', 'slug' => 'services.index'],
            ['name' => 'Tambah Service', 'slug' => 'services.create'],
            ['name' => 'Edit Service', 'slug' => 'services.edit'],
            ['name' => 'Hapus Service', 'slug' => 'services.delete'],
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['slug' => $perm['slug']], $perm);
        }
    }
}