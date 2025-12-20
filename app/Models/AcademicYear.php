<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AcademicYear extends Model
{
    protected $fillable = [
        'year_label',
        'sem1_start_date',
        'sem1_end_date',
        'sem2_start_date',
        'sem2_end_date',
    ];

    /* =========================
     * Relationships
     * ========================= */

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function sections()
    {
        return $this->hasMany(Section::class);
    }

    public function teacherSubjects()
    {
        return $this->hasMany(TeacherSubjects::class);
    }

    public function studentAssignments()
    {
        return $this->hasMany(StudentSectionAssignment::class);
    }

    public function assignedSubjects()
    {
        return $this->hasMany(AssignedSubject::class);
    }

    public function studentSubjectAssignments()
    {
        return $this->hasMany(StudentSubjectAssignment::class);
    }

    public function clusters()
    {
        return $this->hasMany(Cluster::class);
    }

    public function electives()
    {
        return $this->hasMany(Elective::class);
    }

    /* =========================
     * Helpers for current/next year, quarters
     * ========================= */

    public static function getCurrentAcademicYear()
    {
        $today = Carbon::today();

        return self::where(function ($query) use ($today) {
            $query->where('sem1_start_date', '<=', $today)
                ->where('sem1_end_date', '>=', $today);
        })
            ->orWhere(function ($query) use ($today) {
                $query->where('sem2_start_date', '<=', $today)
                    ->where('sem2_end_date', '>=', $today);
            })
            ->first();

                // ✅ Determine which semester applies today
    if ($current) {
        if ($today->between($current->sem1_start_date, $current->sem1_end_date)) {
            $current->current_semester = 1;
        } elseif ($today->between($current->sem2_start_date, $current->sem2_end_date)) {
            $current->current_semester = 2;
        } else {
            $current->current_semester = 1; // fallback if between periods
        }
    }

    return $current;
    }

    public function getQuarterDates(): array
    {
        $settings = \App\Models\Setting::first(); // assume only 1 row (global config)

        if ($settings) {
            return [
                'q1' => ['start' => $settings->q1_start, 'end' => $settings->q1_end],
                'q2' => ['start' => $settings->q2_start, 'end' => $settings->q2_end],
                'q3' => ['start' => $settings->q3_start, 'end' => $settings->q3_end],
                'q4' => ['start' => $settings->q4_start, 'end' => $settings->q4_end],
            ];
        }

        // Fallback: auto-derive from academic year semesters
        return [
            'q1' => [
                'start' => $this->sem1_start_date,
                'end' => $this->sem1_start_date ? Carbon::parse($this->sem1_start_date)->addMonths(2) : null,
            ],
            'q2' => [
                'start' => $this->sem1_start_date ? Carbon::parse($this->sem1_start_date)->addMonths(2)->addDay() : null,
                'end' => $this->sem1_end_date,
            ],
            'q3' => [
                'start' => $this->sem2_start_date,
                'end' => $this->sem2_start_date ? Carbon::parse($this->sem2_start_date)->addMonths(2) : null,
            ],
            'q4' => [
                'start' => $this->sem2_start_date ? Carbon::parse($this->sem2_start_date)->addMonths(2)->addDay() : null,
                'end' => $this->sem2_end_date,
            ],
        ];
    }

    public function getActiveQuarter(): ?string
    {
        $today = Carbon::today();
        $quarters = $this->getQuarterDates();

        foreach ($quarters as $quarter => $range) {
            if ($range['start'] && $range['end'] && $today->between($range['start'], $range['end'])) {
                return $quarter;
            }
        }

        return null; // no quarter is active today
    }

    public static function shouldTriggerArchiving(?Carbon $now = null): bool
    {
        $now = $now ?: Carbon::now();

        $latestYear = self::where('sem2_end_date', '<', $now)
            ->orderByDesc('sem2_end_date')
            ->first();

        if (! $latestYear) {
            return false;
        }

        $nextYear = self::where('sem1_start_date', '>', $latestYear->sem2_end_date)
            ->orderBy('sem1_start_date')
            ->first();

        if (! $nextYear) {
            return false;
        }

        return $now->gt($latestYear->sem2_end_date) && $now->lt($nextYear->sem1_start_date);
    }

    public static function current(?Carbon $now = null): ?self
    {
        $now = $now ?: Carbon::now();

        return self::where('sem1_start_date', '<=', $now)
            ->where('sem2_end_date', '>=', $now)
            ->first();
    }

    public static function next(?Carbon $now = null): ?self
    {
        $now = $now ?: Carbon::now();

        return self::where('sem1_start_date', '>', $now)
            ->orderBy('sem1_start_date')
            ->first();
    }

    /* =========================
     * 🚀 Academic Year Initialization
     * ========================= */

    /**
     * Initialize the *current* academic year.
     * - Copies clusters & electives from previous year into current year
     * - Leaves reset tables empty
     * - Leaves enrollment requests untouched
     */
    public static function initializeCurrentYear(): void
    {
        $currentYear = self::getCurrentAcademicYear();

        if (! $currentYear) {
            Log::warning('⚠️ No current academic year found to initialize.');

            return;
        }

        $newYearId = $currentYear->id;

        DB::transaction(function () use ($newYearId) {
            Log::info('🎯 Initializing Current Academic Year', ['year_id' => $newYearId]);

            /* ---- Copy Tracks ---- */
            $tracksExist = DB::table('track')->exists();
            if ($tracksExist) {
                Log::info('ℹ️ Tracks table already has data → skipping copy (global tracks assumed).');
            } else {
                $lastYear = self::where('id', '<', $newYearId)->orderBy('id', 'desc')->first();
                if ($lastYear) {
                    // copy tracks from previous year if schema had year binding
                    $tracks = DB::table('track')->get();
                    $count = 0;
                    foreach ($tracks as $t) {
                        $data = (array) $t;
                        unset($data['id']);
                        $count++;
                        DB::table('track')->insert($data);
                    }
                    Log::info('✅ Copied Tracks', ['count' => $count]);
                }
            }

            /* ---- Copy Clusters ---- */
            $clustersExist = DB::table('cluster')->where('academic_year_id', $newYearId)->exists();
            if ($clustersExist) {
                Log::info("⚠️ Clusters already exist for academic_year_id={$newYearId}, skipping.");
            } else {
                $lastYear = self::where('id', '<', $newYearId)->orderBy('id', 'desc')->first();
                if ($lastYear) {
                    $clusters = DB::table('cluster')->where('academic_year_id', $lastYear->id)->get();
                    $count = 0;
                    foreach ($clusters as $c) {
                        $data = (array) $c;
                        unset($data['id']);
                        $data['academic_year_id'] = $newYearId;
                        DB::table('cluster')->insert($data);
                        $count++;
                    }
                    Log::info('✅ Copied Clusters', ['count' => $count, 'from_year' => $lastYear->id]);
                }
            }

            /* ---- Copy Electives ---- */
            $electivesExist = DB::table('electives')->where('academic_year_id', $newYearId)->exists();
            if ($electivesExist) {
                Log::info("⚠️ Electives already exist for academic_year_id={$newYearId}, skipping.");
            } else {
                $lastYear = self::where('id', '<', $newYearId)->orderBy('id', 'desc')->first();
                if ($lastYear) {
                    $electives = DB::table('electives')->where('academic_year_id', $lastYear->id)->get();
                    $count = 0;
                    foreach ($electives as $e) {
                        $data = (array) $e;
                        unset($data['id']);
                        $data['academic_year_id'] = $newYearId;
                        DB::table('electives')->insert($data);
                        $count++;
                    }
                    Log::info('✅ Copied Electives', ['count' => $count, 'from_year' => $lastYear->id]);
                }
            }

            /* ---- Reset / Skip ---- */
            Log::info('⚠️ Students, sections, subjects, schedules left empty.');
            Log::info('ℹ️ Enrollment requests remain untouched.');
        });
    }

public static function promoteEligibleStudentsToNextGrade(): void
{
    $currentYear = self::getCurrentAcademicYear();

    if (! $currentYear) {
        Log::warning('⚠️ No current academic year found for promotion checks.');
        return;
    }

    $previousYear = self::where('id', '<', $currentYear->id)
        ->orderBy('id', 'desc')
        ->first();

    if (! $previousYear) {
        Log::warning('⚠️ No previous academic year found to check eligibility.');
        return;
    }

    DB::transaction(function () use ($previousYear, $currentYear) {

        Log::info("🎓 Starting promotion process from year {$previousYear->id} ➜ {$currentYear->id}");

        /**
         * ---------------------------------------------------------------------
         * 1️⃣ COPY CORE SUBJECTS AND ELECTIVES FROM PREVIOUS YEAR
         * ---------------------------------------------------------------------
         */
        try {
            // --- Copy Core Subjects ---
            $coreSubjects = DB::table('core_subjects')
                ->where('academic_year_id', $previousYear->id)
                ->get();

            if ($coreSubjects->isNotEmpty()) {
                $coreCopies = $coreSubjects->map(function ($s) use ($currentYear) {
                    $data = (array) $s;
                    unset($data['id']);
                    $data['academic_year_id'] = $currentYear->id;
                    $data['created_at'] = now();
                    $data['updated_at'] = now();
                    return $data;
                })->toArray();

                DB::table('core_subjects')->insert($coreCopies);
                Log::info("✅ Copied " . count($coreSubjects) . " Core Subjects from {$previousYear->id} ➜ {$currentYear->id}");
            } else {
                Log::warning("⚠️ No Core Subjects found for academic year {$previousYear->id}");
            }

            // --- Copy Electives ---
            $electives = DB::table('electives')
                ->where('academic_year_id', $previousYear->id)
                ->get();

            if ($electives->isNotEmpty()) {
                $electiveCopies = $electives->map(function ($e) use ($currentYear) {
                    $data = (array) $e;
                    unset($data['id']);
                    $data['academic_year_id'] = $currentYear->id;
                    $data['created_at'] = now();
                    $data['updated_at'] = now();
                    return $data;
                })->toArray();

                DB::table('electives')->insert($electiveCopies);
                Log::info("✅ Copied " . count($electives) . " Electives from {$previousYear->id} ➜ {$currentYear->id}");
            } else {
                Log::warning("⚠️ No Electives found for academic year {$previousYear->id}");
            }
        } catch (\Throwable $e) {
            Log::error("❌ Failed to copy Core Subjects or Electives: " . $e->getMessage());
        }

        /**
         * ---------------------------------------------------------------------
         * 2️⃣ PROMOTE STUDENTS (CREATE NEW ENROLLMENTS)
         * ---------------------------------------------------------------------
         */
        $grade11Enrollments = DB::table('student_enrollments')
            ->select('student_id', 'track_id', 'cluster_id', 'enrollment_number')
            ->where('grade_level', '11')
            ->where('academic_year_id', $previousYear->id)
            ->get();

        $promotedCount = 0;
        $failedStudents = [];

        foreach ($grade11Enrollments as $enrollment) {
            $subjects = DB::table('student_subject_assignments')
                ->where('student_id', $enrollment->student_id)
                ->where('academic_year_id', $previousYear->id)
                ->get();

            $eligible = true;
            $failedSubjects = [];

            foreach ($subjects as $subj) {
                if (
                    ($subj->q1 !== null && $subj->q1 < 75) ||
                    ($subj->q2 !== null && $subj->q2 < 75) ||
                    ($subj->q3 !== null && $subj->q3 < 75) ||
                    ($subj->q4 !== null && $subj->q4 < 75)
                ) {
                    $eligible = false;
                    $failedSubjects[] = $subj->assigned_subject_id;
                }
            }

            if ($eligible) {
                $newEnrollmentNumber = $enrollment->enrollment_number . '-AY' . $currentYear->id;

                DB::table('student_enrollments')->insert([
                    'student_id' => $enrollment->student_id,
                    'academic_year_id' => $currentYear->id,
                    'grade_level' => '12',
                    'track_id' => $enrollment->track_id,
                    'cluster_id' => $enrollment->cluster_id,
                    'enrollment_number' => $newEnrollmentNumber,
                    'learner_status' => 'Promoted',
                    'is_enrolled' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $promotedCount++;
                Log::info("🎓 Student {$enrollment->student_id} promoted to Grade 12 (AY {$currentYear->id})");
            } else {
                $failedStudents[] = [
                    'student_id' => $enrollment->student_id,
                    'failed_subjects' => $failedSubjects,
                ];
            }
        }

        Log::info('✅ Promotion complete.', [
            'promoted_students' => $promotedCount,
            'total_checked' => count($grade11Enrollments),
        ]);

        if (! empty($failedStudents)) {
            foreach ($failedStudents as $f) {
                Log::warning("🚫 Student {$f['student_id']} NOT promoted.", [
                    'failed_subject_ids' => $f['failed_subjects'],
                ]);
            }
        }

        /**
         * ---------------------------------------------------------------------
         * 3️⃣ COPY ASSIGNED SUBJECTS FROM PREVIOUS YEAR
         * ---------------------------------------------------------------------
         */
        try {
            $prevSubjects = DB::table('assigned_subjects')
                ->where('academic_year_id', $previousYear->id)
                ->get();

            if ($prevSubjects->isNotEmpty()) {
                $cloned = [];
                foreach ($prevSubjects as $subj) {
                    $copy = collect($subj)
                        ->except(['id', 'created_at', 'updated_at'])
                        ->merge([
                            'academic_year_id' => $currentYear->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ])
                        ->toArray();
                    $cloned[] = $copy;
                }

                DB::table('assigned_subjects')->insert($cloned);
                Log::info("📚 Cloned " . count($cloned) . " AssignedSubjects from year {$previousYear->id} to {$currentYear->id}");
            } else {
                Log::warning("⚠️ No AssignedSubjects found in previous academic year {$previousYear->id}");
            }
        } catch (\Throwable $e) {
            Log::error("❌ Failed to clone AssignedSubjects: " . $e->getMessage());
        }

        /**
         * ---------------------------------------------------------------------
         * 4️⃣ AUTO‑SECTION PROMOTED STUDENTS
         * ---------------------------------------------------------------------
         */
        // try {
        //     Log::info("🚀 Starting auto-sectioning for Academic Year {$currentYear->id} (Grade 12) ...");
        //     $sectioningService = app(\App\Services\SectioningService::class);
        //     $sectioningService->autoSection($currentYear, 1, 12);
        //     $sectioningService->autoSection($currentYear, 2, 12);
        //     Log::info("✅ Auto-sectioning completed for Academic Year {$currentYear->id}.");
        // } catch (\Throwable $e) {
        //     Log::error("❌ Auto-sectioning failed: " . $e->getMessage());
        // }

        Log::info("🎉 Student promotion process finished for year {$currentYear->id}");
    });
}


//     public static function promoteEligibleStudentsToNextGrade(): void
//     {
//         $currentYear = self::getCurrentAcademicYear();

//         if (! $currentYear) {
//             Log::warning('⚠️ No current academic year found for promotion checks.');

//             return;
//         }

//         $previousYear = self::where('id', '<', $currentYear->id)
//             ->orderBy('id', 'desc')
//             ->first();

//         if (! $previousYear) {
//             Log::warning('⚠️ No previous academic year found to check eligibility.');

//             return;
//         }

//         DB::transaction(function () use ($previousYear, $currentYear) {
//             Log::info("🎓 Starting promotion process from year {$previousYear->id} ➜ {$currentYear->id}");

//             // 1️⃣ Find all Grade 11 students in the previous academic year
//             $grade11Students = DB::table('student_subject_assignments')
//                 ->select('student_id')
//                 ->where('grade_level', '11')
//                 ->where('academic_year_id', $previousYear->id)
//                 ->distinct()
//                 ->get();

//             $promotedCount = 0;
//             $failedStudents = [];
//             $promotedStudentIds = [];

//             foreach ($grade11Students as $student) {
//                 // 2️⃣ Get all subject grades for that student
//                 $subjects = DB::table('student_subject_assignments')
//                     ->where('student_id', $student->student_id)
//                     ->where('academic_year_id', $previousYear->id)
//                     ->get();

//                 $eligible = true;
//                 $failedSubjects = [];

//                 // 3️⃣ Check all grades for any grade < 75
//                 foreach ($subjects as $subj) {
//                     // Collect failing subjects if any
//                     if (
//                         ($subj->q1 !== null && $subj->q1 < 75) ||
//                         ($subj->q2 !== null && $subj->q2 < 75) ||
//                         ($subj->q3 !== null && $subj->q3 < 75) ||
//                         ($subj->q4 !== null && $subj->q4 < 75)
//                     ) {
//                         $eligible = false;
//                         $failedSubjects[] = $subj->assigned_subject_id;
//                     }
//                 }

//                 if ($eligible) {
//                     // 4️⃣ Update grade level if passed all subjects
//                     DB::table('students')
//                         ->where('user_id', $student->student_id)
//                         ->update(['grade_level' => '12']);

//                     $promotedCount++;
//                     $promotedStudentIds[] = $student->student_id;

//                     // 5️⃣ Clone the student record for the new academic year
//                     $studentOriginal = DB::table('students')->where('user_id', $student->student_id)->first();

//                     if ($studentOriginal) {
//     // Ensure unique identifiers for the new academic year
//     $newEnrollmentNumber = $studentOriginal->enrollment_number . '-' . $currentYear->id;
//     $newLRN = $studentOriginal->LRN . '-' . $currentYear->id;

//     $newStudentData = collect((array)$studentOriginal)
//         ->except(['id', 'created_at', 'updated_at'])
//         ->merge([
//             'academic_year_id' => $currentYear->id,
//             'grade_level' => '12',
//             'is_passed' => 1,
//             'enrollment_number' => $newEnrollmentNumber,
//             'LRN' => $newLRN,
//             'created_at' => now(),
//             'updated_at' => now(),
//         ])
//         ->toArray();

//     DB::table('students')->insert($newStudentData);

//     Log::info("🎓 Student {$student->student_id} cloned & enrolled to new academic year.", [
//         'academic_year_id' => $currentYear->id,
//         'grade_level' => '12',
//         'enrollment_number' => $newEnrollmentNumber,
//         'LRN' => $newLRN
//     ]);
// }

//                 } else {
//                     // 6️⃣ Collect info for students who failed
//                     $failedStudents[] = [
//                         'student_id' => $student->student_id,
//                         'failed_subjects' => $failedSubjects,
//                         'reason' => 'One or more subjects have grades below 75.',
//                     ];
//                 }
//             }

//             // ✅ Log promoted students
//             Log::info('✅ Promotion complete.', [
//                 'promoted_students' => $promotedCount,
//                 'total_checked' => count($grade11Students),
//             ]);

//             // ⚠️ Log failed students
//             if (! empty($failedStudents)) {
//                 foreach ($failedStudents as $f) {
//                     Log::warning("🚫 Student {$f['student_id']} NOT promoted.", [
//                         'reason' => $f['reason'],
//                         'failed_subject_ids' => $f['failed_subjects'],
//                     ]);
//                 }
//             } else {
//                 Log::info('🎉 All eligible Grade 11 students were promoted successfully.');
//             }

//             // 7️⃣ Auto-enroll newly promoted students into their new sections
//             if (! empty($promotedStudentIds)) {
//                 Log::info('🚀 Starting auto-sectioning for promoted students...', [
//                     'total_promoted' => count($promotedStudentIds),
//                 ]);

//                 try {
//                     $semester = 1; // You can adjust this based on your academic logic
//                     $sectioningService = app(\App\Services\SectioningService::class);
//                     $sectioningService->autoSection($currentYear, $semester, 12);

//                     Log::info('✅ Auto-sectioning process completed for promoted Grade 12 students.');
//                 } catch (\Throwable $e) {
//                     Log::error('❌ Auto-sectioning failed: '.$e->getMessage());
//                 }
//             }
//         });
//     }
}
