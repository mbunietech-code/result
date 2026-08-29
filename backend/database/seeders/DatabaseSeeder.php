<?php

namespace Database\Seeders;

use App\Enums\Role as RoleEnum;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        // Platform super administrator (no tenant).
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@platform.test', 'school_id' => null],
            [
                'name' => 'Platform Super Admin',
                'phone' => '0699000000',
                'password' => Hash::make(env('SUPER_ADMIN_PASSWORD', 'password')),
                'status' => 'active',
            ],
        );
        $superAdmin->syncRoles([RoleEnum::SuperAdmin->value]);

        if (! app()->environment('production')) {
            $this->call(DemoSchoolSeeder::class);
        }
    }
}
