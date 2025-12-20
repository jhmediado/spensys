<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // --------------------------------------------------
        // Create / get Admin role
        // --------------------------------------------------
        $adminRole = Role::firstOrCreate(['name' => 'admin']);

        // --------------------------------------------------
        // Create Admin user
        // --------------------------------------------------
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // Assign role (Spatie)
        $adminUser->syncRoles(['admin']);

        // --------------------------------------------------
        // Optional: role_id column support
        // --------------------------------------------------
        if (Schema::hasColumn('users', 'role_id')) {
            $adminUser->update(['role_id' => $adminRole->id]);
        }

        // --------------------------------------------------
        // Create Employee record for Admin
        // --------------------------------------------------
        Employee::updateOrCreate(
            ['user_id' => $adminUser->id],
            [
                'employee_code' => 'EMP001',
                'first_name'    => 'Admin',
                'middle_name'   => null,
                'last_name'     => 'User',
                'suffix'        => null,
            ]
        );
    }
}
