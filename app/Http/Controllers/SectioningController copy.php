<?php

// namespace App\Http\Controllers;

// use App\Models\AcademicYear;
// use App\Models\Cluster;
// use App\Models\Employee;
// use App\Models\Section;
// use App\Models\StudentSectionAssignment;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Log;

// class SectioningController extends Controller
// {
//     public function autoSectionGrade11(Request $request)
//     {
//         // Use your existing method
//         $academicYear = AcademicYear::getCurrentAcademicYear();
//         if (!$academicYear) {
//             return redirect()->back()->with('error', 'No academic year found.');
//         }

//         // 🔹 Build both semesters
//         foreach ([1, 2] as $semester) {
//             Log::info("Wiping Grade 11 sectioning mappings for semester {$semester} ...", [
//                 'academic_year_id' => $academicYear->id,
//                 'semester' => $semester,
//             ]);

//             // 🔹 Delete subject assignments
//             \App\Models\StudentSubjectAssignment::withoutGlobalScope('academic_year')
//                 ->where('academic_year_id', $academicYear->id)
//                 ->where('grade_level', '11')
//                 ->where('semester', $semester)
//                 ->delete();

//             \App\Models\SectionSubject::withoutGlobalScope('academic_year')
//                 ->where('academic_year_id', $academicYear->id)
//                 ->where('grade_level', '11')
//                 ->where('semester', $semester)
//                 ->delete();

//             // 🔹 StudentSectionAssignments only reset for semester 1
//             if ($semester == 1) {
//                 \App\Models\StudentSectionAssignment::withoutGlobalScope('academic_year')
//                     ->where('academic_year_id', $academicYear->id)
//                     ->delete();

//                 Section::withoutGlobalScope('academic_year')
//                     ->where('academic_year_id', $academicYear->id)
//                     ->where('grade_level', '11')
//                     ->delete();
//             }

//             Log::info("Auto-sectioning Grade 11 for semester {$semester}", [
//                 'academic_year_id' => $academicYear->id,
//                 'semester' => $semester,
//             ]);

//             app(\App\Services\SectioningService::class)->autoSectionGrade11($academicYear, $semester);
//         }

//         return redirect()->back()->with('success', 'Grade 11 students sectioned and subjects assigned for both semesters successfully!');
//     }

//     public function showGrade11Sectioning(Request $request)
//     {
//         $academicYears = AcademicYear::orderBy('year_label', 'desc')->get();

//         $selectedAcademicYear = $request->has('academic_year_id')
//             ? $academicYears->firstWhere('id', $request->academic_year_id)
//             : AcademicYear::getCurrentAcademicYear();

//         if (!$selectedAcademicYear) {
//             $selectedAcademicYear = $academicYears->first();
//         }

//         $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
//         $semester = $request->input('semester', '1');

//         // All teachers
//         $allTeachers = Employee::query()
//             ->join('users', 'employees.user_id', '=', 'users.id')
//             ->where('users.role_id', 2)
//             ->orderBy('employees.last_name')
//             ->select('employees.*')
//             ->get();

//         // Already advisers
//         $adviserIds = Section::withoutGlobalScope('academic_year')
//             ->where('academic_year_id', $selectedAcademicYear->id)
//             ->whereNotNull('adviser_id')
//             ->pluck('adviser_id')
//             ->toArray();

//         // Clusters with students
//         $clusters = Cluster::withoutGlobalScope('academic_year')
//             ->whereHas('students', function ($q) use ($selectedAcademicYear) {
//                 $q->withoutGlobalScope('academic_year')
//                     ->where('grade_level', '11')
//                     ->where('academic_year_id', $selectedAcademicYear->id);
//             })
//             ->with([
//                 'students' => function ($q) use ($selectedAcademicYear) {
//                     $q->withoutGlobalScope('academic_year')
//                         ->where('grade_level', '11')
//                         ->where('academic_year_id', $selectedAcademicYear->id)
//                         ->with([
//                             'sectionAssignments' => function ($query) use ($selectedAcademicYear) {
//                                 $query->withoutGlobalScope('academic_year')
//                                     ->where('academic_year_id', $selectedAcademicYear->id)
//                                     ->with('section');
//                             }
//                         ]);
//                 }
//             ])
//             ->get();

//         return view('admin.sectioning', compact(
//             'clusters',
//             'academicYears',
//             'selectedAcademicYear',
//             'currentAcademicYear',
//             'semester',
//             'allTeachers',
//             'adviserIds'
//         ));
//     }

//     public function assignAdviser(Request $request)
//     {
//         $request->validate([
//             'section_id' => 'required|exists:sections,id',
//             'adviser_id' => 'nullable|exists:employees,id',
//         ]);

//         $section = Section::withoutGlobalScope('academic_year')->findOrFail($request->section_id);

//         if ($request->adviser_id) {
//             $alreadyAssigned = Section::withoutGlobalScope('academic_year')
//                 ->where('academic_year_id', $section->academic_year_id)
//                 ->where('adviser_id', $request->adviser_id)
//                 ->where('id', '!=', $section->id)
//                 ->exists();

//             if ($alreadyAssigned) {
//                 return back()->with('error', 'This teacher is already an adviser for another section.');
//             }
//         }

//         $section->adviser_id = $request->adviser_id;
//         $section->save();

//         return back()->with('success', 'Adviser assigned successfully.');
//     }

//     public function updateName(Request $request, Section $section)
//     {
//         $currentYear = AcademicYear::getCurrentAcademicYear();

//         if (!$currentYear) {
//             return redirect()->back()->with('error', 'No current academic year found. Cannot update section name.');
//         }

//         $validated = $request->validate([
//             'name' => [
//                 'required',
//                 'string',
//                 'max:255',
//                 function ($attribute, $value, $fail) use ($currentYear, $section) {
//                     $exists = Section::withoutGlobalScope('academic_year')
//                         ->where('name', $value)
//                         ->where('id', '!=', $section->id)
//                         ->where('academic_year_id', $currentYear->id)
//                         ->exists();

//                     if ($exists) {
//                         $fail("The section name '{$value}' is already taken in the current academic year.");
//                     }
//                 }
//             ],
//         ]);

//         $newName = $validated['name'];

//         if ($section->name !== $newName) {
//             $section->update(['name' => $newName]);
//             return redirect()->back()->with('success', 'Section name updated successfully!');
//         }

//         return redirect()->back()->with('success', 'No changes were made to the section name.');
//     }
// }

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Employee;
use App\Models\Section;
use App\Models\StudentEnrollment;
use App\Services\SectioningService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SectioningController extends Controller
{
    /**
     * Auto section only NEW students for a specific grade level (11 or 12).
     * Existing sections, advisers, and assignments remain unchanged.
     */
    public function autoSection(Request $request, $gradeLevel = 11)
    {
        $academicYear = AcademicYear::getCurrentAcademicYear();
        if (! $academicYear) {
            return redirect()->back()->with('error', 'No academic year found.');
        }

        foreach ([1, 2] as $semester) {
            Log::info("🔄 Running NEW-STUDENT auto-sectioning for Grade {$gradeLevel}, Semester {$semester}", [
                'academic_year_id' => $academicYear->id,
                'semester' => $semester,
            ]);

            // 🔹 NO deletion — we keep all existing sections, advisers, and assignments.
            // The SectioningService will handle inserting *only new officially enrolled students*.

            try {
                app(SectioningService::class)->autoSection($academicYear, $semester, $gradeLevel);
            } catch (\Throwable $e) {
                Log::error("❌ Auto-section failed for Grade {$gradeLevel}, Semester {$semester}", [
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);

                return redirect()->back()->with('error', "Auto-sectioning failed: {$e->getMessage()}");
            }
        }

        return redirect()->back()->with(
            'success',
            "✅ Auto-sectioning complete! New officially enrolled Grade {$gradeLevel} students have been assigned to sections. Existing sections, advisers, and names were kept intact."
        );
    }

    /**
     * Auto section NEW students for both Grade 11 and 12.
     */
    public function autoSectionAll(Request $request)
    {
        $this->autoSection($request, 11);
        $this->autoSection($request, 12);

        return redirect()->back()->with(
            'success',
            '✅ Auto-sectioning complete! New officially enrolled students for Grades 11 & 12 have been added. Existing sections and advisers were preserved.'
        );
    }

    /**
     * Display the grade-level sectioning view.
     */
    // public function showGradeSectioning(Request $request, $gradeLevel = 11)
    // {
    //     $academicYears = AcademicYear::orderBy('year_label', 'desc')->get();
    //     $selectedAcademicYear = $request->has('academic_year_id')
    //         ? $academicYears->firstWhere('id', $request->academic_year_id)
    //         : AcademicYear::getCurrentAcademicYear();

    //     if (!$selectedAcademicYear) {
    //         $selectedAcademicYear = $academicYears->first();
    //     }

    //     $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
    //     $semester = $request->input('semester', '1');

    //     // All teachers
    //     $allTeachers = Employee::query()
    //         ->join('users', 'employees.user_id', '=', 'users.id')
    //         ->where('users.role_id', 2)
    //         ->orderBy('employees.last_name')
    //         ->select('employees.*')
    //         ->get();

    //     // Already advisers
    //     $adviserIds = Section::withoutGlobalScope('academic_year')
    //         ->where('academic_year_id', $selectedAcademicYear->id)
    //         ->whereNotNull('adviser_id')
    //         ->pluck('adviser_id')
    //         ->toArray();

    //     // Clusters with students of the given grade
    //     $clusters = Cluster::withoutGlobalScope('academic_year')
    //         ->whereHas('students', function ($q) use ($selectedAcademicYear, $gradeLevel) {
    //             $q->withoutGlobalScope('academic_year')
    //                 ->where('grade_level', $gradeLevel)
    //                 ->where('academic_year_id', $selectedAcademicYear->id);
    //         })
    //         ->with([
    //             'students' => function ($q) use ($selectedAcademicYear, $gradeLevel) {
    //                 $q->withoutGlobalScope('academic_year')
    //                     ->where('grade_level', $gradeLevel)
    //                     ->where('academic_year_id', $selectedAcademicYear->id)
    //                     ->with([
    //                         'sectionAssignments' => function ($query) use ($selectedAcademicYear) {
    //                             $query->withoutGlobalScope('academic_year')
    //                                 ->where('academic_year_id', $selectedAcademicYear->id)
    //                                 ->with('section');
    //                         }
    //                     ]);
    //             }
    //         ])
    //         ->get();

    //     return view('admin.sectioning', compact(
    //         'clusters',
    //         'academicYears',
    //         'selectedAcademicYear',
    //         'currentAcademicYear',
    //         'semester',
    //         'allTeachers',
    //         'adviserIds',
    //         'gradeLevel'
    //     ));
    // }

    public function showGradeSectioning(Request $request, $gradeLevel = 11)
    {
        Log::info('=== showGradeSectioning START ===', [
            'requested_grade_level' => $gradeLevel,
            'request_data' => $request->all(),
        ]);

        // Get all academic years
        $academicYears = AcademicYear::orderBy('year_label', 'desc')->get();
        Log::info('Fetched Academic Years', ['count' => $academicYears->count()]);

        // Determine selected academic year
        $selectedAcademicYear = $request->has('academic_year_id')
            ? $academicYears->firstWhere('id', $request->academic_year_id)
            : AcademicYear::getCurrentAcademicYear();

        if (! $selectedAcademicYear) {
            $selectedAcademicYear = $academicYears->first();
        }

        Log::info('Selected Academic Year', [
            'academic_year_id' => $selectedAcademicYear?->id,
            'academic_year_label' => $selectedAcademicYear?->year_label,
        ]);

        $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
        $semester = $request->input('semester', '1');

        // Fetch all teachers
        $allTeachers = Employee::query()
            ->join('users', 'employees.user_id', '=', 'users.id')
            ->where('users.role_id', 2)
            ->orderBy('employees.last_name')
            ->select('employees.*')
            ->get();

        Log::info('Fetched Teachers', ['count' => $allTeachers->count()]);

        // Fetch already assigned advisers
        $adviserIds = Section::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $selectedAcademicYear->id)
            ->whereNotNull('adviser_id')
            ->pluck('adviser_id')
            ->toArray();

        Log::info('Fetched Adviser IDs', ['count' => count($adviserIds), 'adviser_ids' => $adviserIds]);

        // ===============================================
        // 🔍 DEBUG: Check what student enrollments exist
        // ===============================================
        $enrollmentDebug = StudentEnrollment::query()
            ->where('grade_level', $gradeLevel)
            ->where('academic_year_id', $selectedAcademicYear->id)
            ->get(['id', 'student_id', 'cluster_id', 'academic_year_id', 'grade_level', 'is_enrolled']);

        Log::info('Enrollment Debug', [
            'count' => $enrollmentDebug->count(),
            'sample' => $enrollmentDebug->take(5)->toArray(), // show first 5 samples
        ]);

        // Optional diagnostic counts by category
        $countByCluster = $enrollmentDebug->groupBy('cluster_id')->map->count();
        $countByEnrollmentFlag = $enrollmentDebug->groupBy('is_enrolled')->map->count();
        Log::info('Enrollment Distribution', [
            'by_cluster_id' => $countByCluster,
            'by_is_enrolled' => $countByEnrollmentFlag,
        ]);

        // =================================================
        // 🧮 Fetch the Clusters with Enrolled Students
        // =================================================
        $clusters = Cluster::withoutGlobalScope('academic_year')
            ->whereHas('studentEnrollments', function ($q) use ($selectedAcademicYear, $gradeLevel) {
                $q->withoutGlobalScope('academic_year')
                    ->where('grade_level', $gradeLevel)
                    ->where('academic_year_id', $selectedAcademicYear->id)
                    ->where(function ($query) {
                        // accept if enrolled = 1 or null
                        $query->where('is_enrolled', 1)->orWhereNull('is_enrolled');
                    });
            })
            ->with([
                'studentEnrollments' => function ($q) use ($selectedAcademicYear, $gradeLevel) {
                    $q->withoutGlobalScope('academic_year')
                        ->where('grade_level', $gradeLevel)
                        ->where('academic_year_id', $selectedAcademicYear->id)
                        ->where(function ($query) {
                            $query->where('is_enrolled', 1)->orWhereNull('is_enrolled');
                        })
                        ->with([
                            'student',
                            'student.sectionAssignments' => function ($query) use ($selectedAcademicYear) {
                                $query->withoutGlobalScope('academic_year')
                                    ->where('academic_year_id', $selectedAcademicYear->id)
                                    ->with('section');
                            },
                        ]);
                },
            ])
            ->get();

        Log::info('Fetched Clusters', [
            'count' => $clusters->count(),
            'cluster_ids' => $clusters->pluck('id')->toArray(),
        ]);

        Log::info('=== showGradeSectioning END ===');

        // Return data
        return view('admin.sectioning', compact(
            'clusters',
            'academicYears',
            'selectedAcademicYear',
            'currentAcademicYear',
            'semester',
            'allTeachers',
            'adviserIds',
            'gradeLevel'
        ));
    }

    /**
     * Assign adviser manually.
     */
    public function assignAdviser(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'adviser_id' => 'nullable|exists:employees,id',
        ]);

        $section = Section::withoutGlobalScope('academic_year')->findOrFail($request->section_id);

        if ($request->adviser_id) {
            $alreadyAssigned = Section::withoutGlobalScope('academic_year')
                ->where('academic_year_id', $section->academic_year_id)
                ->where('adviser_id', $request->adviser_id)
                ->where('id', '!=', $section->id)
                ->exists();

            if ($alreadyAssigned) {
                return back()->with('error', 'This teacher is already an adviser for another section.');
            }
        }

        $section->adviser_id = $request->adviser_id;
        $section->save();

        return back()->with('success', 'Adviser assigned successfully.');
    }

    /**
     * Update section name.
     */
    public function updateName(Request $request, Section $section)
    {
        $currentYear = AcademicYear::getCurrentAcademicYear();

        if (! $currentYear) {
            return redirect()->back()->with('error', 'No current academic year found. Cannot update section name.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) use ($currentYear, $section) {
                    $exists = Section::withoutGlobalScope('academic_year')
                        ->where('name', $value)
                        ->where('id', '!=', $section->id)
                        ->where('academic_year_id', $currentYear->id)
                        ->exists();

                    if ($exists) {
                        $fail("The section name '{$value}' is already taken in the current academic year.");
                    }
                },
            ],
        ]);

        $newName = $validated['name'];

        if ($section->name !== $newName) {
            $section->update(['name' => $newName]);

            return redirect()->back()->with('success', 'Section name updated successfully!');
        }

        return redirect()->back()->with('success', 'No changes were made to the section name.');
    }
}
