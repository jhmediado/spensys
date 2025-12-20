<?php

// namespace App\Services;

// use App\Models\Section;
// use App\Models\Student;
// use App\Models\StudentSectionAssignment;
// use App\Models\StudentSubjectAssignment;
// use App\Models\AssignedSubject;
// use App\Models\TeacherSubjects;
// use App\Models\Cluster;
// use App\Models\SectionSubject;
// use App\Models\Setting;
// use App\Models\Elective;
// use App\Models\CoreSubject;
// use Illuminate\Support\Facades\Log;

// class SectioningService
// {
//     private int $maxPerSection = 40;

//     private function getRankedGrade11Students($clusterId, $academicYearId)
//     {
//         return Student::withoutGlobalScope('academic_year')
//             ->where('cluster_id', $clusterId)
//             ->where('grade_level', '11')
//             ->where('academic_year_id', $academicYearId)
//             ->where('is_passed', 1);
//     }

//     public function autoSectionGrade11($academicYear, $semester)
//     {
//         Log::info("▶ START autoSectionGrade11()", [
//             'academic_year_id' => $academicYear->id,
//             'semester' => $semester
//         ]);

//         $settings = Setting::first();
//         $roomCount = (int) ($settings->room_count ?? 0);
//         $sectionTemplate = $settings->section_naming_template ?? 'Cluster {cluster} - Sec {number}';

//         $totalStudents = Student::withoutGlobalScope('academic_year')
//             ->where('grade_level', 11)
//             ->where('academic_year_id', $academicYear->id)
//             ->count();

//         if ($totalStudents === 0) {
//             Log::warning("⚠ No Grade 11 students found for academic_year_id={$academicYear->id}");
//         }

//         if ($roomCount <= 0) {
//             Log::warning("⚠ room_count is not set or is zero in Settings. Defaulting max per section = {$this->maxPerSection}");
//         } else {
//             $this->maxPerSection = (int) ceil($totalStudents / max($roomCount, 1));
//         }

//         Log::info("Max students per section calculated.", [
//             'total_students' => $totalStudents,
//             'room_count' => $roomCount,
//             'max_per_section' => $this->maxPerSection
//         ]);

//         // Log unclustered students
//         $unclusteredCount = Student::withoutGlobalScope('academic_year')
//             ->whereNull('cluster_id')
//             ->where('grade_level', 11)
//             ->where('academic_year_id', $academicYear->id)
//             ->where('is_passed', 1)
//             ->count();
//         if ($unclusteredCount > 0) {
//             Log::warning("⚠ Found {$unclusteredCount} Grade 11 students with NULL cluster_id for academic_year_id={$academicYear->id}");
//         }

//         $clusters = Cluster::withoutGlobalScope('academic_year')
//             ->with([
//                 'students' => function ($query) use ($academicYear) {
//                     $query->withoutGlobalScope('academic_year')
//                         ->where('grade_level', 11)
//                         ->where('academic_year_id', $academicYear->id)
//                         ->where('is_passed', 1);
//                 }
//             ])->get();

//         $allSectionSubjectData = [];

//         foreach ($clusters as $cluster) {
//             $students = $cluster->students;
//             $studentCount = $students->count();

//             Log::info("Processing cluster", [
//                 'cluster_id' => $cluster->id,
//                 'student_count' => $studentCount,
//                 'semester' => $semester
//             ]);

//             if ($studentCount === 0) {
//                 Log::warning("⚠ Cluster {$cluster->id} has no ranked students (academic_year_id={$academicYear->id}). Ensure cluster assignments are set.");
//                 continue;
//             }

//             $sections_needed = (int) ceil($studentCount / $this->maxPerSection);

//             $sectionsData = [];
//             for ($i = 1; $i <= $sections_needed; $i++) {
//                 $sectionName = strtr($sectionTemplate, [
//                     '{cluster}' => $cluster->id,
//                     '{number}' => $i,
//                     '{year}' => $academicYear->year ?? $academicYear->id,
//                     '{grade}' => '11',
//                 ]);

//                 $sectionsData[] = [
//                     'name' => $sectionName,
//                     'cluster_id' => $cluster->id,
//                     'grade_level' => 11,
//                     'academic_year_id' => $academicYear->id,
//                     'created_at' => now(),
//                     'updated_at' => now(),
//                 ];
//             }

//             if ($semester == 1) {
//                 Section::withoutGlobalScope('academic_year')
//                     ->upsert(
//                         $sectionsData,
//                         ['name', 'cluster_id', 'academic_year_id', 'grade_level'],
//                         ['updated_at']
//                     );
//             }

//             $sections = Section::withoutGlobalScope('academic_year')
//                 ->where('cluster_id', $cluster->id)
//                 ->where('academic_year_id', $academicYear->id)
//                 ->where('grade_level', 11)
//                 ->get();

//             if ($sections->isEmpty()) {
//                 Log::warning("⚠ No sections generated for cluster {$cluster->id} (semester {$semester}). Check cluster/student data.");
//             }

//             $trackIds = $students->pluck('track_id')->unique()->filter()->all();
//             if (empty($trackIds)) {
//                 Log::warning("⚠ Cluster {$cluster->id} has students with NO track_id assigned.");
//             }

//             $assignedSubjects = AssignedSubject::withoutGlobalScope('academic_year')
//                 ->whereIn('track_id', $trackIds)
//                 ->where(function ($query) use ($cluster) {
//                     $query->whereNull('cluster_id')->orWhere('cluster_id', $cluster->id);
//                 })
//                 ->where('academic_year_id', $academicYear->id)
//                 ->where('semester', $semester)
//                 ->where('grade_level', 11)
//                 ->get();

//             if ($assignedSubjects->isEmpty()) {
//                 Log::warning("⚠ No AssignedSubjects found for cluster {$cluster->id} (track(s): " . implode(',', $trackIds) . ", semester {$semester}).");
//             }

//             $coreSubjects = $assignedSubjects->filter(fn($s) => $s->subject_type === CoreSubject::class)->values();
//             $electives = $assignedSubjects->filter(fn($s) => $s->subject_type === Elective::class)->values();

//             Log::info("Subjects fetched", [
//                 'cluster_id' => $cluster->id,
//                 'semester' => $semester,
//                 'core_count' => $coreSubjects->count(),
//                 'electives_count' => $electives->count()
//             ]);

//             // Elective distribution
//             $electivesForSections = [];
//             $electiveArr = $electives->all();
//             $electiveCount = count($electiveArr);
//             $currElectiveIdx = 0;

//             foreach ($sections as $section) {
//                 $assignedElectives = [];
//                 for ($k = 0; $k < 2; $k++) {
//                     if ($electiveCount > 0) {
//                         $assignedElectives[] = $electiveArr[$currElectiveIdx % $electiveCount];
//                         $currElectiveIdx++;
//                     }
//                 }
//                 $electivesForSections[$section->id] = $assignedElectives;
//             }

//             Log::debug("Elective assignments sample for cluster {$cluster->id}", [
//                 'section_id' => $sections->first()->id ?? null,
//                 'electives' => collect($electivesForSections[$sections->first()->id] ?? [])->pluck('id')
//             ]);

//             $teachersBySubject = TeacherSubjects::withoutGlobalScope('academic_year')
//                 ->whereIn('assigned_subject_id', $assignedSubjects->pluck('id'))
//                 ->get()
//                 ->groupBy('assigned_subject_id');

//             foreach ($assignedSubjects as $as) {
//                 if (!$teachersBySubject->has($as->id) || $teachersBySubject->get($as->id)->isEmpty()) {
//                     Log::warning("⚠ No teachers assigned to subject {$as->id} in cluster {$cluster->id} (semester {$semester}). Will set employee_id as null.");
//                 }
//             }

//             $sectionSubjectTeachers = [];
//             foreach ($assignedSubjects as $assignedSubject) {
//                 $teachers = $teachersBySubject->get($assignedSubject->id, collect());
//                 foreach ($sections as $idx => $section) {
//                     $teacherIdx = $teachers->isEmpty() ? null : $idx % $teachers->count();
//                     $employeeId = $teachers->isEmpty() ? null : $teachers->values()->get($teacherIdx)->employee_id ?? null;
//                     $sectionSubjectTeachers[$section->id][$assignedSubject->id] = $employeeId;
//                 }
//             }

//             foreach ($sections as $section) {
//                 foreach ($coreSubjects as $coreSubject) {
//                     $allSectionSubjectData[] = [
//                         'section_id' => $section->id,
//                         'assigned_subject_id' => $coreSubject->id,
//                         'employee_id' => $sectionSubjectTeachers[$section->id][$coreSubject->id] ?? null,
//                         'academic_year_id' => $academicYear->id,
//                         'semester' => $semester,
//                         'grade_level' => 11,
//                         'created_at' => now(),
//                         'updated_at' => now(),
//                     ];
//                 }
//                 foreach ($electivesForSections[$section->id] as $elective) {
//                     $allSectionSubjectData[] = [
//                         'section_id' => $section->id,
//                         'assigned_subject_id' => $elective->id,
//                         'employee_id' => $sectionSubjectTeachers[$section->id][$elective->id] ?? null,
//                         'academic_year_id' => $academicYear->id,
//                         'semester' => $semester,
//                         'grade_level' => 11,
//                         'created_at' => now(),
//                         'updated_at' => now(),
//                     ];
//                 }
//             }

//             // Student distribution (same as your code, skipped for brevity — unchanged except logs)
//             if ($semester == 1) {
//                 $males = $students->where('sex', 'Male')->shuffle()->values();
//                 $females = $students->where('sex', 'Female')->shuffle()->values();
//                 $sectionsCount = $sections->count();
//                 $sectionAssignmentsArr = [];

//                 foreach ($males as $idx => $student) {
//                     $section = $sections[$idx % $sectionsCount];
//                     $sectionAssignmentsArr[$section->id][] = $student;
//                 }
//                 foreach ($females as $idx => $student) {
//                     $section = $sections[$idx % $sectionsCount];
//                     $sectionAssignmentsArr[$section->id][] = $student;
//                 }

//                 $studentAssignments = [];
//                 foreach ($sectionAssignmentsArr as $sectionId => $studentList) {
//                     foreach ($studentList as $student) {
//                         $studentAssignments[] = [
//                             'student_id' => $student->id,
//                             'academic_year_id' => $academicYear->id,
//                             'section_id' => $sectionId,
//                             'created_at' => now(),
//                             'updated_at' => now(),
//                         ];
//                     }
//                 }

//                 $studentAssignments = collect($studentAssignments)
//                     ->unique(fn($item) => $item['student_id'] . '-' . $item['academic_year_id'])
//                     ->values()->all();

//                 Log::debug("Sample Student->Section assignments", [
//                     'sample' => $studentAssignments[0] ?? []
//                 ]);

//                 StudentSectionAssignment::withoutGlobalScope('academic_year')
//                     ->upsert(
//                         $studentAssignments,
//                         ['student_id', 'academic_year_id'],
//                         ['section_id', 'updated_at']
//                     );
//             }

//             $assignments = StudentSectionAssignment::withoutGlobalScope('academic_year')
//                 ->where('academic_year_id', $academicYear->id)
//                 ->whereIn('student_id', $students->pluck('id'))
//                 ->get()
//                 ->keyBy('student_id');

//             $studentSubjectAssignments = [];
//             foreach ($assignments as $studentId => $assignment) {
//                 $subjectsForSection = collect($allSectionSubjectData)
//                     ->where('section_id', $assignment->section_id);
//                 foreach ($subjectsForSection as $entry) {
//                     $studentSubjectAssignments[] = [
//                         'student_id' => $studentId,
//                         'assigned_subject_id' => $entry['assigned_subject_id'],
//                         'academic_year_id' => $academicYear->id,
//                         'semester' => $semester,
//                         'employee_id' => $entry['employee_id'],
//                         'grade_level' => $entry['grade_level'],
//                         'created_at' => now(),
//                         'updated_at' => now(),
//                     ];
//                 }
//             }

//             $studentSubjectAssignments = collect($studentSubjectAssignments)
//                 ->unique(fn($item) =>
//                     $item['student_id'] . '-' . $item['assigned_subject_id'] . '-' . $item['academic_year_id'] . '-' . $item['semester'])
//                 ->values()->all();

//             Log::debug("Sample Student->Subject assignment", [
//                 'sample' => $studentSubjectAssignments[0] ?? []
//             ]);

//             StudentSubjectAssignment::withoutGlobalScope('academic_year')
//                 ->upsert(
//                     $studentSubjectAssignments,
//                     ['student_id', 'assigned_subject_id', 'academic_year_id', 'semester'],
//                     ['employee_id', 'grade_level', 'updated_at']
//                 );
//         }

//         $allSectionSubjectData = collect($allSectionSubjectData)
//             ->unique(fn($item) =>
//                 $item['section_id'] . '-' . $item['assigned_subject_id'] . '-' . $item['academic_year_id'] . '-' . $item['semester'])
//             ->values()->all();

//         Log::debug("Sample SectionSubject record before UPSERT", [
//             'sample' => $allSectionSubjectData[0] ?? []
//         ]);

//         SectionSubject::withoutGlobalScope('academic_year')
//             ->upsert(
//                 $allSectionSubjectData,
//                 ['section_id', 'assigned_subject_id', 'academic_year_id', 'semester'],
//                 ['employee_id', 'grade_level', 'updated_at']
//             );

//         Log::info("✅ UPSERT SUMMARY", [
//             'semester' => $semester,
//             'section_subjects' => count($allSectionSubjectData)
//         ]);

//         Log::info("▶ END autoSectionGrade11()", [
//             'academic_year_id' => $academicYear->id,
//             'semester' => $semester,
//         ]);
//     }
// }


namespace App\Services;

use App\Models\Section;
use App\Models\Student;
use App\Models\StudentSectionAssignment;
use App\Models\StudentSubjectAssignment;
use App\Models\AssignedSubject;
use App\Models\TeacherSubjects;
use App\Models\Cluster;
use App\Models\SectionSubject;
use App\Models\Setting;
use App\Models\Elective;
use App\Models\CoreSubject;
use Illuminate\Support\Facades\Log;

class SectioningService
{
    private int $maxPerSection = 40;

    /**
     * Automatically create or reassign sections and subjects
     * @param object $academicYear
     * @param int $semester
     * @param int $gradeLevel
     */
    public function autoSection($academicYear, $semester, $gradeLevel = 11)
    {
        Log::info("▶ START autoSection()", [
            'academic_year_id' => $academicYear->id,
            'semester' => $semester,
            'grade_level' => $gradeLevel
        ]);

        //------------------------------------------------------------------
        // 1️⃣ LOAD SETTINGS & CALCULATE GLOBAL MAX PER SECTION
        //------------------------------------------------------------------
        $settings = Setting::first();
        $roomCount = (int) ($settings->room_count ?? 0);
        $sectionTemplate = $settings->section_naming_template ?? 'Cluster {cluster} - Sec {number}';

        // Count all enrolled students for this academic year (all grades & clusters)
        $totalEnrolledStudents = Student::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->count();

        if ($roomCount > 0 && $totalEnrolledStudents > 0) {
            $this->maxPerSection = (int) ceil($totalEnrolledStudents / $roomCount);
        }

        Log::info("📏 Calculated Section Capacity", [
            'total_students_academic_year' => $totalEnrolledStudents,
            'room_count' => $roomCount,
            'max_per_section' => $this->maxPerSection
        ]);

        //------------------------------------------------------------------
        // 2️⃣ FETCH ALL STUDENTS FOR SPECIFIED GRADE LEVEL
        //------------------------------------------------------------------
        $studentsAll = Student::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->where('is_passed', 1)
            ->get();

        if ($studentsAll->isEmpty()) {
            Log::warning("⚠ No students found for Grade {$gradeLevel} in Academic Year {$academicYear->id}");
            return;
        }

        Log::info("🎯 Found {$studentsAll->count()} enrolled students for Grade {$gradeLevel}");

        //------------------------------------------------------------------
        // 3️⃣ CLEAR OLD SECTION AND SUBJECT ASSIGNMENTS FOR THIS YEAR/GRADE
        //------------------------------------------------------------------
        Log::info("🧹 Clearing existing section-subject assignments (for rebuild)...");

        StudentSectionAssignment::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->whereIn('student_id', $studentsAll->pluck('id'))
            ->delete();

        StudentSubjectAssignment::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->where('semester', $semester)
            ->delete();

        SectionSubject::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->where('semester', $semester)
            ->delete();

        //------------------------------------------------------------------
        // 4️⃣ GROUP STUDENTS BY CLUSTER
        //------------------------------------------------------------------
        $clusteredStudents = $studentsAll->groupBy('cluster_id');
        $allSectionSubjectData = [];

        //------------------------------------------------------------------
        // 5️⃣ LOOP BY CLUSTER
        //------------------------------------------------------------------
        foreach ($clusteredStudents as $clusterId => $students) {
            if (!$clusterId) {
                Log::warning("⚠ Students found with NULL cluster_id, skipping...");
                continue;
            }

            $cluster = Cluster::withoutGlobalScope('academic_year')->find($clusterId);
            if (!$cluster) {
                Log::warning("⚠ Cluster {$clusterId} not found, skipping...");
                continue;
            }

            $studentCount = $students->count();
            Log::info("📦 Processing Cluster {$clusterId}", [
                'student_count' => $studentCount
            ]);

            //------------------------------------------------------------------
            // 6️⃣ DETERMINE EXISTING AND REQUIRED SECTIONS
            //------------------------------------------------------------------
            $sections = Section::withoutGlobalScope('academic_year')
                ->where('cluster_id', $clusterId)
                ->where('academic_year_id', $academicYear->id)
                ->where('grade_level', $gradeLevel)
                ->orderBy('id')
                ->get();

            $neededSections = (int) ceil($studentCount / $this->maxPerSection);
            $existingCount = $sections->count();

            if ($existingCount < $neededSections) {
                $toCreate = $neededSections - $existingCount;
                Log::info("🆕 Creating {$toCreate} section(s) for cluster {$clusterId}");

                $sectionsData = [];
                for ($i = 1; $i <= $toCreate; $i++) {
                    $sectionName = strtr($sectionTemplate, [
                        '{cluster}' => $clusterId,
                        '{number}' => $existingCount + $i,
                        '{year}' => $academicYear->year ?? $academicYear->id,
                        '{grade}' => $gradeLevel,
                    ]);

                    $sectionsData[] = [
                        'name' => $sectionName,
                        'cluster_id' => $clusterId,
                        'grade_level' => $gradeLevel,
                        'academic_year_id' => $academicYear->id,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                Section::withoutGlobalScope('academic_year')
                    ->upsert($sectionsData, ['name', 'cluster_id', 'academic_year_id', 'grade_level'], ['updated_at']);
            }

            $sections = Section::withoutGlobalScope('academic_year')
                ->where('cluster_id', $clusterId)
                ->where('academic_year_id', $academicYear->id)
                ->where('grade_level', $gradeLevel)
                ->orderBy('id')
                ->get();

            //------------------------------------------------------------------
            // 7️⃣ DISTRIBUTE STUDENTS EVENLY BY GENDER
            //------------------------------------------------------------------
            $males = $students->where('sex', 'Male')->shuffle()->values();
            $females = $students->where('sex', 'Female')->shuffle()->values();
            $sectionsCount = max(1, $sections->count());

            $studentAssignments = [];
            foreach ($males as $idx => $student) {
                $section = $sections[$idx % $sectionsCount];
                $studentAssignments[] = [
                    'student_id' => $student->id,
                    'academic_year_id' => $academicYear->id,
                    'section_id' => $section->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
            foreach ($females as $idx => $student) {
                $section = $sections[$idx % $sectionsCount];
                $studentAssignments[] = [
                    'student_id' => $student->id,
                    'academic_year_id' => $academicYear->id,
                    'section_id' => $section->id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            StudentSectionAssignment::withoutGlobalScope('academic_year')
                ->upsert($studentAssignments, ['student_id', 'academic_year_id'], ['section_id', 'updated_at']);

            //------------------------------------------------------------------
            // 8️⃣ FETCH ASSIGNED SUBJECTS (CORE + ELECTIVES)
            //------------------------------------------------------------------
            $trackIds = $students->pluck('track_id')->unique()->filter()->all();

            $assignedSubjects = AssignedSubject::withoutGlobalScope('academic_year')
                ->whereIn('track_id', $trackIds)
                ->where(function ($query) use ($cluster) {
                    $query->whereNull('cluster_id')->orWhere('cluster_id', $cluster->id);
                })
                ->where('academic_year_id', $academicYear->id)
                ->where('semester', $semester)
                ->where('grade_level', $gradeLevel)
                ->get();

            $coreSubjects = $assignedSubjects->filter(fn($s) => $s->subject_type === CoreSubject::class)->values();
            $electives = $assignedSubjects->filter(fn($s) => $s->subject_type === Elective::class)->values();

            // //------------------------------------------------------------------
            // // 9️⃣ DISTRIBUTE ELECTIVES PER SECTION
            // //------------------------------------------------------------------
            // $electivesForSections = [];
            // $electiveArr = $electives->all();
            // $electiveCount = count($electiveArr);
            // $currElectiveIdx = 0;

            // foreach ($sections as $section) {
            //     $assignedElectives = [];
            //     for ($k = 0; $k < 2; $k++) { // 2 electives per section
            //         if ($electiveCount > 0) {
            //             $assignedElectives[] = $electiveArr[$currElectiveIdx % $electiveCount];
            //             $currElectiveIdx++;
            //         }
            //     }
            //     $electivesForSections[$section->id] = $assignedElectives;
            // }

            //------------------------------------------------------------------
// 9️⃣ DISTRIBUTE ELECTIVES PER SECTION (NO LIMIT)
//------------------------------------------------------------------
$electivesForSections = [];
$electiveArr = $electives->all();
$electiveCount = count($electiveArr);

foreach ($sections as $section) {
    // Assign ALL available electives to each section
    $assignedElectives = [];

    if ($electiveCount > 0) {
        foreach ($electiveArr as $elective) {
            $assignedElectives[] = $elective;
        }
    }

    $electivesForSections[$section->id] = $assignedElectives;
}

            //------------------------------------------------------------------
            // 🔟 ASSIGN TEACHERS TO SUBJECTS (BALANCED)
            //------------------------------------------------------------------
            $teachersBySubject = TeacherSubjects::withoutGlobalScope('academic_year')
                ->whereIn('assigned_subject_id', $assignedSubjects->pluck('id'))
                ->get()
                ->groupBy('assigned_subject_id');

            $sectionSubjectTeachers = [];
            foreach ($assignedSubjects as $as) {
                $teachers = $teachersBySubject->get($as->id, collect());
                foreach ($sections as $idx => $section) {
                    $teacherIdx = $teachers->isEmpty() ? null : ($idx % max($teachers->count(), 1));
                    $employeeId = $teachers->isEmpty() ? null : ($teachers->values()->get($teacherIdx)->employee_id ?? null);
                    $sectionSubjectTeachers[$section->id][$as->id] = $employeeId;
                }
            }

            //------------------------------------------------------------------
            // 11️⃣ PREPARE SECTION-SUBJECT ENTRIES
            //------------------------------------------------------------------
            foreach ($sections as $section) {
                foreach ($coreSubjects as $core) {
                    $allSectionSubjectData[] = [
                        'section_id' => $section->id,
                        'assigned_subject_id' => $core->id,
                        'employee_id' => $sectionSubjectTeachers[$section->id][$core->id] ?? null,
                        'academic_year_id' => $academicYear->id,
                        'semester' => $semester,
                        'grade_level' => $gradeLevel,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                foreach ($electivesForSections[$section->id] ?? [] as $elective) {
                    $allSectionSubjectData[] = [
                        'section_id' => $section->id,
                        'assigned_subject_id' => $elective->id,
                        'employee_id' => $sectionSubjectTeachers[$section->id][$elective->id] ?? null,
                        'academic_year_id' => $academicYear->id,
                        'semester' => $semester,
                        'grade_level' => $gradeLevel,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            //------------------------------------------------------------------
            // 12️⃣ MAP STUDENT->SUBJECTS BASED ON SECTION ASSIGNMENTS
            //------------------------------------------------------------------
            $assignments = StudentSectionAssignment::withoutGlobalScope('academic_year')
                ->where('academic_year_id', $academicYear->id)
                ->whereIn('student_id', $students->pluck('id'))
                ->get()
                ->keyBy('student_id');

            $studentSubjectAssignments = [];
            foreach ($assignments as $studentId => $assignment) {
                $subjectsForSection = collect($allSectionSubjectData)
                    ->where('section_id', $assignment->section_id);
                foreach ($subjectsForSection as $entry) {
                    $studentSubjectAssignments[] = [
                        'student_id' => $studentId,
                        'assigned_subject_id' => $entry['assigned_subject_id'],
                        'academic_year_id' => $academicYear->id,
                        'semester' => $semester,
                        'employee_id' => $entry['employee_id'],
                        'grade_level' => $entry['grade_level'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            StudentSubjectAssignment::withoutGlobalScope('academic_year')->upsert(
                $studentSubjectAssignments,
                ['student_id', 'assigned_subject_id', 'academic_year_id', 'semester'],
                ['employee_id', 'grade_level', 'updated_at']
            );

            Log::info("✅ Cluster {$clusterId} complete. Students assigned: {$students->count()}");
        }

        //------------------------------------------------------------------
        // 13️⃣ FINALIZE SECTION-SUBJECT UPSERT (ensures uniqueness)
        //------------------------------------------------------------------
        $allSectionSubjectData = collect($allSectionSubjectData)
            ->unique(fn($item) =>
                $item['section_id'] . '-' . $item['assigned_subject_id'] . '-' . $item['academic_year_id'] . '-' . $item['semester'])
            ->values()->all();

        SectionSubject::withoutGlobalScope('academic_year')->upsert(
            $allSectionSubjectData,
            ['section_id', 'assigned_subject_id', 'academic_year_id', 'semester'],
            ['employee_id', 'grade_level', 'updated_at']
        );

        Log::info("📘 SectionSubject records synced", [
            'total_records' => count($allSectionSubjectData)
        ]);

        Log::info("▶ END autoSection()", [
            'academic_year' => $academicYear->id,
            'semester' => $semester,
            'grade_level' => $gradeLevel,
        ]);
    }
}