<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentEnrollment;
use App\Models\Track;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Carbon\Carbon;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create();

        /* -------------------------------------------------
         | CURRENT ACADEMIC YEAR
         ------------------------------------------------- */
        $currentAY = AcademicYear::getCurrentAcademicYear();

        if (! $currentAY) {
            $this->command->error('❌ No active academic year.');
            return;
        }

        /* -------------------------------------------------
         | TRACKS WITH CLUSTERS (CURRENT AY)
         ------------------------------------------------- */
       $tracks = Track::whereHas('clusters', function ($q) use ($currentAY) {
            $q->where('academic_year_id', $currentAY->id)
            ->where('is_active', true);
        })
        ->with(['clusters' => function ($q) use ($currentAY) {
            $q->where('academic_year_id', $currentAY->id)
            ->where('is_active', true);
        }])
        ->get();

        if ($tracks->isEmpty()) {
            $this->command->error('❌ No tracks with clusters found.');
            return;
        }

        $password = Hash::make('password123');
        $total = 100;

        $created = 0;
        $skipped = 0;

        for ($i = 1; $i <= $total; $i++) {

            /* -------------------------------------------------
             | STUDENT NAME
             ------------------------------------------------- */
            $firstName  = $faker->firstName;
            $middleName = $faker->optional()->firstName;
            $lastName   = $faker->lastName;

            /* -------------------------------------------------
             | EMAIL (firstname.lastname@example.com)
             ------------------------------------------------- */
            $baseEmail = strtolower(
                Str::slug("{$firstName}.{$lastName}", '.')
            );

            $email = "{$baseEmail}@example.com";

            $counter = 1;
            while (User::where('email', $email)->exists()) {
                $email = "{$baseEmail}{$counter}@example.com";
                $counter++;
            }

            /* -------------------------------------------------
             | STATUS DISTRIBUTION
             ------------------------------------------------- */
           // 60 Approved, 20 Rejected, 20 Pending
            $isPassed = $i <= 60 ? 1 : ($i <= 80 ? 0 : null); 

            /* -------------------------------------------------
             | USER
             ------------------------------------------------- */
            if (User::where('email', $email)->exists()) {
                $skipped++;
                continue;
            }

            $user = User::create([
                'email'             => $email,
                'password'          => $password,
                'role_id'           => 3, // student
                'email_verified_at' => $isPassed === null ? null : now(),
            ]);

            /* -------------------------------------------------
             | STUDENT
             ------------------------------------------------- */
            $gradeLevel = $faker->randomElement([11, 12]);
            $learnerStatus = $gradeLevel == 11
                ? 'New'
                : $faker->randomElement(['Regular', 'Transferee']);

            // UNIQUE LRN
            do {
                $lrn = '11' . str_pad(rand(1, 9999999999), 10, '0', STR_PAD_LEFT);
            } while (Student::where('LRN', $lrn)->exists());

            $student = Student::create([
                'user_id' => $user->id,
                'LRN' => $lrn,
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'sex' => $faker->randomElement(['Male', 'Female']),
                'date_of_birth' => $faker->date('Y-m-d', '2007-12-31'),
                'age' => Carbon::parse($faker->date())->age,
                'current_grade_level' => $gradeLevel,
                'learners_status' => $learnerStatus,
                'is_passed' => $isPassed,
            ]);

            /* -------------------------------------------------
             | ENROLL APPROVED STUDENTS ONLY
             ------------------------------------------------- */
           if ($isPassed === 1) {

                $track = $tracks->random();

                if ($track->clusters->isEmpty()) {
                    $skipped++;
                    continue;
                }

                $cluster = $track->clusters->random();

                StudentEnrollment::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'academic_year_id' => $currentAY->id,
                    ],
                    [
                        'grade_level' => $gradeLevel,
                        'track_id' => $track->id,
                        'cluster_id' => $cluster->id,
                        'enrollment_number' => 'ENR'.now()->year.str_pad($i, 4, '0', STR_PAD_LEFT),
                        'learner_status' => $learnerStatus,
                        'is_enrolled' => true,
                    ]
                );
            }

            /* -------------------------------------------------
             | REQUIREMENTS
             ------------------------------------------------- */
            foreach (['sf9', 'birthcertificate', 'photo'] as $type) {

                if ($isPassed === null && rand(0, 1)) continue;

                if ($student->requirements()->where('type', $type)->exists()) {
                    continue;
                }

                $path = "student-requirements/{$student->id}/{$type}.pdf";
                Storage::disk('public')->put($path, 'dummy');

                $student->requirements()->create([
                    'type' => $type,
                    'file_path' => $path,
                    'is_passed' => $isPassed === 1,
                ]);
            }

            $created++;
        }

        $this->command->info('✅ Student seeding completed.');
        $this->command->line("➕ Created: {$created}");
        $this->command->line("⏭ Skipped (existing): {$skipped}");
        $this->command->line("📘 Enrolled student {$student->id} → Track: {$track->name}, Cluster: {$cluster->name}");
    }
}
