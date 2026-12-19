<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $superAdmin = Role::firstOrCreate(['name' => 'superadmin']);
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'author']);

        // Konto startowe z rolą superadmin
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'SuperAdmin',
                'password' => 'password123',
            ]
        );

        $user->assignRole($superAdmin);
    }
}
