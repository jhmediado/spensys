<?php

namespace App\Imports;

use App\Models\AcademicYear;
use App\Models\User;
use App\Models\Student;
use App\Models\Cluster;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class StudentImport implements ToCollection, WithHeadingRow
{
    public $failedRows = [];
    public $successCount = 0;
    public $successfulEmails = [];

    public function collection(Collection $rows)
    {
        Log::info('Student import started', ['row_count' => $rows->count()]);

        // Fetch all clusters, make a map: name => id (case insensitive)
        $clusters = Cluster::all()->keyBy(function ($c) {
            return strtolower(trim($c->name));
        });

        if ($clusters->isEmpty()) {
            Log::warning('No clusters found in the database. All rows may fail cluster validation.');
        }

        $allowedGradeLevels = [11, 12];

        foreach ($rows as $row) {
            $rowArr = $row->toArray();
            $errors = [];

            $requiredFields = [
                'enrollment_number',
                'lrn',
                'first_name',
                'last_name',
                'email',
                'grade_level',
                'cluster'
            ];
            $missing = [];
            foreach ($requiredFields as $field) {
                if (!array_key_exists($field, $rowArr)) {
                    $missing[] = $field;
                }
            }
            if (!empty($missing)) {
                $rowArr['errors'] = 'Missing columns: ' . implode(', ', $missing);
                $this->failedRows[] = $rowArr;
                Log::warning('Row missing columns', [
                    'missing' => $missing,
                    'row' => $rowArr
                ]);
                continue;
            }

            // Enrollment Number
            if (empty($rowArr['enrollment_number']) || !preg_match('/^\d{1,25}$/', $rowArr['enrollment_number'])) {
                $errors[] = 'Enrollment number is required and must be a number (up to 25 digits).';
            } elseif (Student::where('enrollment_number', $rowArr['enrollment_number'])->exists()) {
                $errors[] = 'Duplicate enrollment number.';
            }

            // LRN
            if (empty($rowArr['lrn']) || !preg_match('/^\d{12}$/', $rowArr['lrn'])) {
                $errors[] = 'LRN is required and must be exactly 12 digits.';
            } elseif (Student::where('LRN', $rowArr['lrn'])->exists()) {
                $errors[] = 'Duplicate LRN.';
            }

            // Email
            if (empty($rowArr['email'])) {
                $errors[] = 'Email is required.';
            } elseif (User::where('email', $rowArr['email'])->exists()) {
                $errors[] = 'Duplicate email.';
            } elseif (!Str::endsWith($rowArr['email'], '@gmail.com')) {
                $errors[] = 'Email must end with @gmail.com.';
            }

            // First Name
            if (empty($rowArr['first_name']) || !preg_match('/^[\pL\s.\-ñÑ]{2,50}$/u', $rowArr['first_name'])) {
                $errors[] = 'First name is required, 2-50 letters (letters, space, hyphen, dot, and enye allowed).';
            }
            // Middle Name (optional)
            if (!empty($rowArr['middle_name']) && !preg_match('/^[\pL\s.\-ñÑ]{2,50}$/u', $rowArr['middle_name'])) {
                $errors[] = 'Middle name must be 2-50 letters (letters, space, hyphen, dot, and enye allowed).';
            }
            // Last Name
            if (empty($rowArr['last_name']) || !preg_match('/^[\pL\s.\-ñÑ]{2,50}$/u', $rowArr['last_name'])) {
                $errors[] = 'Last name is required, 2-50 letters (letters, space, hyphen, dot, and enye allowed).';
            }
            // Suffix (optional)
            if (!empty($rowArr['suffix']) && !preg_match('/^[\pL\s]{1,4}$/u', $rowArr['suffix'])) {
                $errors[] = 'Suffix must only contain letters, max 4 characters.';
            }

            // GRADE LEVEL VALIDATION
            if (empty($rowArr['grade_level'])) {
                $errors[] = 'Grade level is required.';
            } elseif (!in_array($rowArr['grade_level'], $allowedGradeLevels)) {
                $errors[] = 'Grade level must be 11 or 12.';
            }

            // CLUSTER VALIDATION (map to ID)
            $clusterName = strtolower(trim($rowArr['cluster']));
            $clusterModel = $clusters->get($clusterName);

            if (empty($rowArr['cluster'])) {
                $errors[] = 'Cluster is required.';
            } elseif (!$clusterModel) {
                $errors[] = 'Cluster "' . $rowArr['cluster'] . '" not found in system. Allowed: ' . implode(', ', $clusters->keys()->all());
            }

            // If any errors
            if (!empty($errors)) {
                $rowArr['errors'] = implode(" ", $errors);
                $this->failedRows[] = $rowArr;
                Log::warning('Row failed validation', [
                    'enrollment_number' => $rowArr['enrollment_number'] ?? null,
                    'LRN' => $rowArr['lrn'] ?? null,
                    'email' => $rowArr['email'] ?? null,
                    'errors' => $errors,
                ]);
                continue;
            }

            // --- Save to DB ---
            try {
                DB::transaction(function () use ($rowArr, $clusterModel) {
                    $user = User::create([
                        'role_id' => 3, // Student role (adjust as needed)
                        'email'    => $rowArr['email'],
                        'password' => bcrypt('defaultpassword'),
                    ]);
                    $ay = AcademicYear::getCurrentAcademicYear();
                    if (!$ay) {
                        throw new \RuntimeException('No active Academic Year found.');
                    }
                    $student = Student::create([
                        'user_id'           => $user->id,
                        'enrollment_number' => $rowArr['enrollment_number'],
                        'academic_year_id'  => $ay->id,
                        'is_passed'         => true,
                        'LRN'               => $rowArr['lrn'],
                        'first_name'        => $rowArr['first_name'],
                        'middle_name'       => $rowArr['middle_name'] ?? null,
                        'last_name'         => $rowArr['last_name'],
                        'suffix'            => $rowArr['suffix'] ?? null,
                        'grade_level'       => $rowArr['grade_level'],
                        'cluster_id'        => $clusterModel->id, // <-- Store the ID, not the name!
                    ]);
                    if (!$user || !$student) {
                        throw new \RuntimeException('Failed to create user or student record.');
                    }
                    $user->assignRole('student');
                });

                Log::info('Row imported successfully', [
                    'enrollment_number' => $rowArr['enrollment_number'],
                    'LRN' => $rowArr['lrn'],
                    'email' => $rowArr['email'],
                    'cluster_id' => $clusterModel->id,
                ]);
                $this->successCount++;
                $this->successfulEmails[] = $rowArr['email'];
            } catch (\Throwable $e) {
                $rowArr['errors'] = $e->getMessage();
                $this->failedRows[] = $rowArr;
                Log::error('Exception thrown during row import', [
                    'enrollment_number' => $rowArr['enrollment_number'] ?? null,
                    'LRN' => $rowArr['lrn'] ?? null,
                    'email' => $rowArr['email'] ?? null,
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        Log::info('Student import completed', [
            'success_count' => $this->successCount,
            'failed_count' => count($this->failedRows),
        ]);
    }

    public function getSuccessfulEmails()
    {
        return $this->successfulEmails;
    }
}
