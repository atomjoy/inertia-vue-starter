<?php

namespace Database\Seeders;

use App\Enums\Permissions\SystemPermission;
use App\Models\User;
use App\Enums\Roles\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\PermissionRegistrar;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $email = env('ADMIN_EMAIL', 'admin@example.com');

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'owner_email' => $email,
                'name' => env('ADMIN_NAME', 'Administrator'),
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password123')),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole(UserRole::SUPERADMIN);

        $admin->givePermissionTo(SystemPermission::LIMIT_BYPASS);
    }
}
