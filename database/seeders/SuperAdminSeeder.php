<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat role super_admin jika belum ada
        $role = Role::firstOrCreate([
            'name' => 'super_admin',
            'guard_name' => 'web',
        ]);

        // 2. Assign semua permission ke role super_admin
        $permissions = Permission::all();
        $role->syncPermissions($permissions);

        // 3. Assign role ke user superadmin@example.com jika ada
        $user = User::where('email', 'superadmin@example.com')->first();
        if ($user) {
            $user->assignRole($role);
        }
    }
} 