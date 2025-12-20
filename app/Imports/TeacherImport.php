<?php
namespace App\Imports;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log; // <-- Add this line
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class TeacherImport implements ToCollection, WithHeadingRow
{
    public $failedRows = [];
    public $successCount = 0;  // Add this property to track successes

    public function collection(Collection $rows)
    {
        Log::info('Teacher import started', ['row_count' => $rows->count()]);

        foreach ($rows as $row) {
            $rowArr = $row->toArray();
            $errors = [];

            // Email duplication check
            if (User::where('email', $rowArr['email'])->exists()) {
                $errors[] = 'Duplicate email.';
            }

            // Email must end with @gmail.com
            if (!Str::endsWith($rowArr['email'], '@gmail.com')) {
                $errors[] = 'Email must end with @gmail.com.';
            }

            // Employee code duplication check
            if (!empty($rowArr['employee_code']) && Employee::where('employee_code', $rowArr['employee_code'])->exists()) {
                $errors[] = 'Duplicate employee code.';
            }

            // If errors, collect row with errors for export later
            if (!empty($errors)) {
                $rowArr['errors'] = implode(" ", $errors);
                $this->failedRows[] = $rowArr;

                Log::warning('Row failed validation', [
                    'email' => $rowArr['email'] ?? null,
                    'employee_code' => $rowArr['employee_code'] ?? null,
                    'errors' => $errors,
                ]);

                continue;
            }

            // If passed, do the insert
            try {
                DB::transaction(function () use ($rowArr) {
                    $user = User::create([
                        'role_id' => 2, // Adjust as needed!
                        'email'    => $rowArr['email'],
                        'password' => Hash::make($rowArr['password'] ?? 'defaultPassword123'),
                    ]);

                    $user->assignRole('teacher'); // 👈 This makes hasRole('teacher') return true
                    Employee::create([
                        'user_id'       => $user->id,
                        'employee_code' => $rowArr['employee_code'] ?? null,
                        'first_name'    => $rowArr['first_name'] ?? null,
                        'middle_name'   => $rowArr['middle_name'] ?? null,
                        'last_name'     => $rowArr['last_name'] ?? null,
                        'suffix'        => $rowArr['suffix'] ?? null,
                    ]);
                });
                Log::info('Row imported successfully', [
                    'email' => $rowArr['email'],
                    'employee_code' => $rowArr['employee_code'] ?? null,
                ]);
                $this->successCount++; // Increment success count for each successful import
            } catch (\Exception $e) {
                $rowArr['errors'] = $e->getMessage();
                $this->failedRows[] = $rowArr;
                Log::error('Exception thrown during row import', [
                    'email' => $rowArr['email'] ?? null,
                    'employee_code' => $rowArr['employee_code'] ?? null,
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        Log::info('Teacher import completed', [
            'success_count' => $this->successCount,
            'failed_count' => count($this->failedRows),
        ]);
    }
}