<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create SuperAdmin role
        $role = Role::firstOrCreate([
            'slug' => 'superadmin'
        ], [
            'name' => 'SuperAdmin'
        ]);

        // Create user admin
        $user = User::firstOrCreate([
            'email' => 'admin@arsenicproject.com'
        ], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
        ]);

        // Attach role to user
        $user->roles()->syncWithoutDetaching([$role->id]);

        // Grant all permissions to SuperAdmin
        $allPerms = Permission::pluck('id')->all();
        $role->permissions()->sync($allPerms);
    }
}