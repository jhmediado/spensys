<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\Cluster;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Faker\Factory as Faker;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        // Ensure Spatie "teacher" role exists
        $teacherRole = Role::firstOrCreate([
            'name' => 'teacher',
            'guard_name' => 'web',
        ]);

        // Active clusters only
        $clusters = Cluster::where('is_active', true)->pluck('id');

        $startCode = 4; // EMP004

        for ($i = 0; $i < 10; $i++) {

            $firstName  = $faker->firstName;
            $middleName = $faker->optional()->firstName;
            $lastName   = $faker->lastName;

            $email = strtolower(
                "{$firstName}.{$lastName}" . ($i + 1) . '@example.com'
            );

            // 1️⃣ Create user — ALREADY VERIFIED
            $user = User::create([
                'email'             => $email,
                'password'          => Hash::make('password'),
                'email_verified_at' => now(), // ✅ same effect as markEmailAsVerified()
                'role_id'           => 2,
            ]);

            // 2️⃣ Assign Spatie role
            $user->syncRoles([$teacherRole->name]);

            // 3️⃣ Create employee (cluster-aware)
            Employee::create([
                'user_id'       => $user->id,
                'employee_code' => 'EMP' . str_pad($startCode + $i, 3, '0', STR_PAD_LEFT),
                'first_name'    => $firstName,
                'middle_name'   => $middleName,
                'last_name'     => $lastName,
                'suffix'        => $faker->optional()->randomElement(['Jr.', 'Sr.', 'III']),
                'cluster_id'    => $clusters->isNotEmpty()
                    ? $clusters->random()
                    : null,
            ]);
        }
    }
}
