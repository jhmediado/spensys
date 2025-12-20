<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Faker\Factory as Faker;

class Grd12Seeder extends Seeder
{
    public function run()
    {
        $faker = Faker::create();

        $grade_levels   = ['11', '12'];
        $school_types   = ['Public', 'Private'];
        $jhs_completion = ['Yes', 'No', 'N/A'];

        // 🔹 Use Academic Year ID = 2 explicitly
        $academicYear = AcademicYear::find(2);
        if (!$academicYear) {
            $this->command->warn("⚠️ Academic Year with ID=2 not found. Please seed AcademicYear first!");
            return;
        }
        $school_year_id = $academicYear->id;

        // Clusters for tracks
        $academicClusters = Cluster::activeForAcademicYear($school_year_id)
            ->where('track_id', 1)->pluck('id')->toArray();

        $techproClusters = Cluster::activeForAcademicYear($school_year_id)
            ->where('track_id', 2)->pluck('id')->toArray();

        // Pre-hash password once (saves CPU)
        $hashedPassword = Hash::make('password');

        $total     = 5000;   // configurable
        $chunkSize = 500;

        // Counter to enforce at least 100 "not passed but with files"
        $falseWithFilesCount  = 0;
        $targetFalseWithFiles = 100;

        for ($start = 1; $start <= $total; $start += $chunkSize) {
            $users              = [];
            $students           = [];
            $studentRequirements = [];

            for ($i = $start; $i < $start + $chunkSize && $i <= $total; $i++) {
                $track_id   = rand(1, 2);
                $cluster_id = $track_id === 1
                    ? $faker->randomElement($academicClusters)
                    : $faker->randomElement($techproClusters);

                $grade_level    = $faker->randomElement($grade_levels);
                $learners_status = $grade_level == '11'
                    ? 'Regular'
                    : $faker->randomElement(['Regular', 'Transferee']);

                // Fake student data
                $first_name      = $faker->firstName;
                $middle_name     = $faker->firstName;
                $last_name       = $faker->lastName;
                $suffix          = $faker->optional(0.1)->suffix;
                $sex             = $faker->randomElement(['Male', 'Female']);
                $enrollment_no   = 'ENRRRRRR' . str_pad($i, 4, '0', STR_PAD_LEFT);
                $lrn             = '11' . str_pad(random_int(0, 9999999999), 10, '0', STR_PAD_LEFT);
                $religion        = $faker->randomElement([
                    'Roman Catholic',
                    'Iglesia ni Cristo',
                    'Protestant',
                    'Islam',
                    'None',
                    'Others'
                ]);
                $barangay        = $faker->streetName;
                $province        = $faker->state;
                $house_address   = $faker->address;
                $zipcode         = $faker->postcode;
                $place_of_birth  = $faker->city;
                $contact_number  = $faker->numerify('09#########');

                $is_disabled     = $faker->boolean(5);
                $is_4ps          = $faker->boolean(10);
                $is_passed       = $faker->boolean(85); // Most students passed
                $is_indigenous   = $faker->boolean(3);
                $ip_ic           = $is_indigenous ? $faker->word : null;
                $is_same_address = $faker->boolean(80);

                $jhs_avg          = $faker->randomFloat(2, 75, 97);
                $jhs_comp         = $faker->randomElement($jhs_completion);
                $jhs_type         = $faker->randomElement($school_types);
                $jhs_school_name  = $faker->company . " High School";
                $jhs_address      = $faker->address;
                $jhs_sy_start     = random_int(2017, 2022);
                $jhs_last_sy      = $jhs_sy_start . '-' . ($jhs_sy_start + 1);
                $jhs_school_id    = 'JHSID' . str_pad($i, 4, '0', STR_PAD_LEFT);

                // Build User
                $users[] = [
                    'email'      => strtolower($faker->unique()->userName . $i . '@example.com'),
                    'password'   => $hashedPassword,
                    'role_id'    => 3,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                // Build Student
                $students[] = [
                    'track_id'          => $track_id,
                    'cluster_id'        => $cluster_id,
                    'enrollment_number' => $enrollment_no,
                    'academic_year_id'  => $school_year_id, // 🔹 Always Academic Year 2
                    'is_disabled'       => $is_disabled,
                    'is_4ps'            => $is_4ps,
                    'is_passed'         => $is_passed,
                    'first_name'        => $first_name,
                    'middle_name'       => $middle_name,
                    'last_name'         => $last_name,
                    'suffix'            => $suffix,
                    'LRN'               => $lrn,
                    'date_of_birth'     => $faker->date('Y-m-d', '2007-12-31'),
                    'place_of_birth'    => $place_of_birth,
                    'sex'               => $sex,
                    'religion'          => $religion,
                    'contact_number'    => $contact_number,
                    'is_indigenous'     => $is_indigenous,
                    'ip_ic'             => $ip_ic,
                    'house_address'     => $house_address,
                    'barangay'          => $barangay,
                    'province'          => $province,
                    'zipcode'           => $zipcode,
                    'is_same_address'   => $is_same_address,
                    'learners_status'   => $learners_status,
                    'jhs_average'       => $jhs_avg,
                    'jhs_completion'    => $jhs_comp,
                    'jhs_school_name'   => $jhs_school_name,
                    'jhs_type'          => $jhs_type,
                    'jhs_address'       => $jhs_address,
                    'jhs_last_school_year_attended' => $jhs_last_sy,
                    'jhs_school_id'     => $jhs_school_id,
                    'grade_level'       => $grade_level,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ];
            }

            // ✅ Insert Users
            DB::table('users')->insert($users);

            // Get inserted IDs
            $userIds = DB::table('users')
                ->orderBy('id', 'desc')
                ->take(count($users))
                ->pluck('id')
                ->reverse()
                ->values()
                ->toArray();

            // Map Student→User
            foreach ($students as $index => &$student) {
                $student['user_id'] = $userIds[$index];
            }

            // Insert Students
            DB::table('students')->insert($students);

            // Get Student IDs
            $studentIds = DB::table('students')
                ->orderBy('id', 'desc')
                ->take(count($students))
                ->pluck('id')
                ->reverse()
                ->values()
                ->toArray();

            // ✅ Build Requirements
            foreach ($students as $index => $studentData) {
                $sid = $studentIds[$index];

                $hasRequirements = false;
                $markPassed      = false;

                if ($studentData['is_passed']) {
                    $hasRequirements = true;
                    $markPassed      = true;
                } else {
                    if ($falseWithFilesCount < $targetFalseWithFiles) {
                        $hasRequirements = true;
                        $markPassed      = false;
                        $falseWithFilesCount++;
                    }
                }

                if ($hasRequirements) {
                    // Default requirements
                    $requirements = [
                        ['type' => 'sf9', 'file_name' => "sf9.pdf", 'fake_content' => "Dummy SF9 Form for Student {$sid}"],
                        ['type' => 'birthcertificate', 'file_name' => "birth_cert.pdf", 'fake_content' => "Dummy Birth Certificate for Student {$sid}"],
                        ['type' => 'photo', 'file_name' => "photo.jpg", 'fake_content' => "This simulates a JPG file for Student {$sid}"],
                    ];

                    // ✅ Skip completion cert for Grade 12 Transferees
                    if (!($studentData['grade_level'] == '12' && $studentData['learners_status'] === 'Transferee')) {
                        $requirements[] = [
                            'type'        => 'completion_certificate',
                            'file_name'   => "completion_cert.pdf",
                            'fake_content' => "Completion Certificate for Student {$sid}",
                        ];
                    }

                    foreach ($requirements as $req) {
                        $path = "student-requirements/{$sid}/{$req['file_name']}";

                        // Create dummy file in storage/app/public
                        Storage::disk('public')->put($path, $req['fake_content']);

                        $studentRequirements[] = [
                            'student_id' => $sid,
                            'type'       => $req['type'],
                            'file_path'  => $path,
                            'is_passed'  => $markPassed,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }

            if (!empty($studentRequirements)) {
                DB::table('student_requirements')->insert($studentRequirements);
            }

            // Assign roles to Users
            DB::table('model_has_roles')->insert(
                collect($userIds)->map(fn($id) => [
                    'role_id'    => 3,      // student role
                    'model_type' => User::class,
                    'model_id'   => $id,
                ])->toArray()
            );

            $this->command->info("Inserted chunk for Academic Year 2: " . min($userIds) . " - " . max($userIds));
        }
    }
}