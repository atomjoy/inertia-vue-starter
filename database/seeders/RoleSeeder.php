<?php

namespace Database\Seeders;

use App\Enums\Roles\UserRole;
use App\Enums\Permissions\SystemPermission;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (UserRole::values() as $role) {
            Role::firstOrCreate(['name' => $role]);
        }

        foreach (SystemPermission::values() as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }
    }
}
