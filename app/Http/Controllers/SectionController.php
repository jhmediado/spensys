<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Employee;
use App\Models\Section;
use App\Models\SectionSubject;
use App\Models\StudentSectionAssignment;
use App\Models\StudentSubjectAssignment;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SectionController extends Controller
{
    // public function index(Request $request)
    // {
    //     // Get filter inputs (nullable, optional)
    //     $gradeLevel = $request->input('grade_level');
    //     $academicYearId = $request->input('academic_year_id');

    //     // Base query with relationships
    //     $query = Section::with('cluster')->orderBy('name');

    //     // Apply filters only if provided
    //     if ($gradeLevel) {
    //         $query->where('grade_level', $gradeLevel);
    //     }

    //     if ($academicYearId) {
    //         $query->where('academic_year_id', $academicYearId);
    //     }

    //     $sections = $query->get();

    //     // Attach student count to each section
    //     $sectionsWithCounts = $sections->map(function ($section) {
    //         $studentCount = StudentSectionAssignment::where('section_id', $section->id)->count();
    //         return [
    //             'id' => $section->id,
    //             'name' => $section->name,
    //             'cluster' => $section->cluster->name ?? null,
    //             'grade_level' => $section->grade_level,
    //             'academic_year_id' => $section->academic_year_id,
    //             'student_count' => $studentCount,
    //         ];
    //     });

    //     return view('admin.subjectassignment.show', [
    //         'sections' => $sections,
    //         'sectionsWithCounts' => $sectionsWithCounts,
    //     ]);
    // }

    // public function show($id, Request $request)
    // {
    //     try {
    //         // --- Authenticated teacher setup ---
    //         $teacherUser = $request->user();
    //         $teacher = $teacherUser->employee ?? null;

    //         Log::info('SectionController@show called', [
    //             'id' => $id,
    //             'user_id' => $request->user()->id ?? null,
    //         ]);

    //         // --- Get available academic years (for dropdowns and filters) ---
    //         $academicYears = AcademicYear::orderByDesc('id')->get();

    //         // --- Step 1: Load section first (no academic year filter) ---
    //         $section = Section::with(['cluster', 'academicYear'])->findOrFail($id);

    //         // --- Step 2: Determine which academic year to work with ---
    //         $selectedAcademicYearId = $request->input('academic_year_id');
    //         if ($selectedAcademicYearId) {
    //             // If user selected a specific AY, use it
    //             $activeAcademicYear = AcademicYear::find($selectedAcademicYearId);
    //         } else {
    //             // Otherwise use section's AY if it exists, else current AY
    //             $activeAcademicYear =
    //                 $section->academicYear ?? AcademicYear::getCurrentAcademicYear();
    //         }

    //         $activeAcademicYearId = $activeAcademicYear->id ?? null;

    //         Log::info('Academic year check', [
    //             'activeAcademicYearId' => $activeAcademicYearId,
    //             'academicYears_count' => $academicYears->count(),
    //         ]);

    //         // --- Step 3: Determine semester ---
    //         $currentSemester = (int) ($request->input('semester') ?? 1);
    //         Log::info('Current semester', ['semester' => $currentSemester]);

    //         if (!$activeAcademicYearId) {
    //             Log::warning('No active academic year found');
    //             return back()->withErrors('No active academic year found.');
    //         }

    //         // --- Step 4: Load all sections for that selected AY ---
    //         $sections = Section::with('cluster')
    //             ->where('academic_year_id', $activeAcademicYearId)
    //             ->orderBy('name')
    //             ->get();

    //         Log::info('Sections fetched for active academic year', [
    //             'count' => $sections->count(),
    //             'ids' => $sections->pluck('id')->all(),
    //         ]);

    //         // --- Step 5: Enrollments for this section & AY ---
    //         $enrollments = StudentSectionAssignment::with(['student', 'academicYear'])
    //             ->where('section_id', $section->id)
    //             ->where('academic_year_id', $activeAcademicYearId)
    //             ->get();

    //         Log::info('Enrollments fetched', ['count' => $enrollments->count()]);

    //         // ✅ Deduplicate student entries
    //         $students = $enrollments->pluck('student')->unique('id')->values();
    //         $studentIds = $students->pluck('id')->all();

    //         Log::info('Students deduplicated', ['count' => count($studentIds)]);

    //         // --- Step 6: Section Subjects ---
    //         $sectionSubjects = SectionSubject::with([
    //             'assignedSubject.subject',
    //             'assignedSubject.track',
    //             'assignedSubject.cluster',
    //             'employee',
    //         ])
    //             ->where('section_id', $section->id)
    //             ->where('academic_year_id', $activeAcademicYearId)
    //             ->where('semester', $currentSemester)
    //             ->get();

    //         Log::info('Section subjects fetched', ['count' => $sectionSubjects->count()]);

    //         // Build an easy lookup map for the Blade view
    //         $sectionSubjectsMap = [];
    //         foreach ($sectionSubjects as $ss) {
    //             $sectionSubjectsMap[$ss->assigned_subject_id] = $ss;
    //         }

    //         // --- Step 7: Student Subject Assignments ---
    //         $studentSubjectAssignments = StudentSubjectAssignment::with([
    //             'assignedSubject.subject',
    //             'assignedSubject.teachers'
    //         ])
    //             ->whereIn('student_id', $studentIds)
    //             ->where('academic_year_id', $activeAcademicYearId)
    //             ->where('semester', $currentSemester)
    //             ->get()
    //             ->unique(fn($ssa) => $ssa->student_id . '-' . $ssa->assigned_subject_id)
    //             ->values();

    //         Log::info('Student subject assignments loaded', [
    //             'count' => $studentSubjectAssignments->count()
    //         ]);

    //         // --- Step 8: Load Teachers (role_id = 2 only) ---
    //         $teachers = Employee::whereHas('user', function ($q) {
    //             $q->where('role_id', 2);
    //         })
    //             ->with(['sectionSubjects', 'advisorySections'])
    //             ->get();

    //         Log::info('Teachers loaded', ['count' => $teachers->count()]);

    //         // Keep variable naming the same as original code to avoid any Blade breakage
    //         $student_subject_assignments = $studentSubjectAssignments;

    //         // --- Step 9: Return View With All Needed Data ---
    //      return view('admin.subject-assignment', compact(
    //     'section',
    //     'sections',
    //     'sectionSubjects',
    //     'enrollments',
    //     'academicYears',
    //     'activeAcademicYearId',
    //     'currentSemester',
    //     'student_subject_assignments',
    //     'students',
    //     'sectionSubjectsMap',
    //     'teachers'
    // ))->with('currentAcademicYearId', $activeAcademicYearId);
    //     }
    //     // --- Error Handling ---
    //     catch (ModelNotFoundException $e) {
    //         Log::error('Section not found', [
    //             'id' => $id,
    //             'activeAcademicYearId' => $activeAcademicYearId ?? null,
    //         ]);
    //         return redirect()
    //             ->route('sectionsubjectassign.sectionsubjectassign.sections.index')
    //             ->withErrors('Section not found.');
    //     } catch (\Throwable $e) {
    //         Log::error('Error loading subject assignment page', [
    //             'user_id' => $request->user()->id ?? null,
    //             'error' => $e->getMessage(),
    //             'trace' => $e->getTraceAsString(),
    //         ]);
    //         return back()->withErrors('An unexpected error occurred. Please contact the administrator.');
    //     }
    // }
    public function index(Request $request)
    {
        try {
            Log::info('SectionController@index called', [
                'grade_level' => $request->input('grade_level'),
                'academic_year_id' => $request->input('academic_year_id'),
            ]);

            /* ------------------------------------------------------------
             * Step 1 — Load Academic Years for Dropdown
             * ------------------------------------------------------------ */
            $academicYears = AcademicYear::orderByDesc('id')->get();
            $activeAcademicYearId = $request->input('academic_year_id');

            /* ------------------------------------------------------------
             * Step 2 — Build Sections Query
             * ------------------------------------------------------------ */
            $query = Section::with(['cluster', 'academicYear'])
                ->orderByDesc('academic_year_id')
                ->orderBy('name');

            if ($request->filled('grade_level')) {
                $query->where('grade_level', $request->grade_level);
            }

            if ($activeAcademicYearId) {
                $query->where('academic_year_id', $activeAcademicYearId);
            }

            $sections = $query->get();

            Log::info('Sections fetched in index()', [
                'count' => $sections->count(),
                'academic_year_filter' => $activeAcademicYearId ?? 'ALL',
            ]);

            /* ------------------------------------------------------------
             * Step 3 — Temporary “Option 2” In‑Memory Cluster Re‑Map
             * ------------------------------------------------------------ */
            // Load all clusters for the selected AY (or all if showing “All”)
            $clusterQuery = Cluster::query();
            if ($activeAcademicYearId) {
                $clusterQuery->where('academic_year_id', $activeAcademicYearId);
            }
            $clusters = $clusterQuery->get()->keyBy('name'); // “Cluster 1” => Cluster Model

            // Map cluster names by “prefix” (before “- Sec X”)
            $sections->transform(function ($sec) use ($clusters) {
                // If the cluster relation is missing, try to infer from its name
                if (! $sec->cluster) {
                    $clusterPrefix = trim(strtok($sec->name, '-')); // “Cluster 3 – Sec 1” → “Cluster 3”
                    if ($clusters->has($clusterPrefix)) {
                        $sec->setRelation('cluster', $clusters->get($clusterPrefix));
                    }
                }

                return $sec;
            });

            /* ------------------------------------------------------------
             * Step 4 — Return View
             * ------------------------------------------------------------ */
            return view('admin.subjectassignment.show', compact(
                'sections',
                'academicYears',
                'activeAcademicYearId'
            ));
        }

        /* ------------------------------------------------------------
         * Step 5 — Error Handling
         * ------------------------------------------------------------ */
        catch (\Throwable $e) {
            Log::error('Error in SectionController@index', [
                'user_id' => $request->user()->id ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors('An unexpected error occurred while loading sections.');
        }
    }

public function show($id, Request $request)
{
    try {
        // --- Authenticated teacher setup ---
        $teacherUser = $request->user();
        $teacher = $teacherUser->employee ?? null;

        Log::info('SectionController@show called', [
            'id' => $id,
            'user_id' => $request->user()->id ?? null,
        ]);

        // --- Academic years for dropdown filters ---
        $academicYears = AcademicYear::orderByDesc('id')->get();

        // --- Step 1: Load section ---
        $section = Section::with(['cluster', 'academicYear'])->findOrFail($id);

        // --- Step 2: Determine academic year ---
        $selectedAcademicYearId = $request->input('academic_year_id');
        if ($selectedAcademicYearId) {
            $activeAcademicYear = AcademicYear::find($selectedAcademicYearId);
        } else {
            $activeAcademicYear = $section->academicYear ?? AcademicYear::getCurrentAcademicYear();
        }
        $activeAcademicYearId = $activeAcademicYear->id ?? null;

        if (! $activeAcademicYearId) {
            Log::warning('No active academic year found');
            return back()->withErrors('No active academic year found.');
        }

        // --- Step 3: Determine semester ---
        $currentSemester = (int) ($request->input('semester') ?? 1);

        Log::info('AY/Semester resolved', [
            'activeAcademicYearId' => $activeAcademicYearId,
            'semester' => $currentSemester,
        ]);

        // --- Step 4: Load all sections for that AY ---
        $sections = Section::with(['cluster', 'academicYear'])
            ->where('academic_year_id', $activeAcademicYearId)
            ->orderBy('name')
            ->get();

        /* -----------------------------------------------------------
         * Optional cluster re‑map (kept from your version)
         * ----------------------------------------------------------- */
        if ($sections->count()) {
            $clusterNamesMap = Cluster::where('academic_year_id', $activeAcademicYearId)
                ->pluck('id', 'name');

            $beforeAY = AcademicYear::where('id', '<', $activeAcademicYearId)
                ->orderByDesc('id')
                ->first();

            $oldClusterNames = collect();
            if ($beforeAY) {
                $oldClusterNames = Cluster::where('academic_year_id', $beforeAY->id)->pluck('id', 'name');
            }

            $sections->transform(function ($sec) use ($clusterNamesMap, $oldClusterNames) {
                if (! $sec->cluster || $sec->cluster->academic_year_id != $sec->academic_year_id) {
                    if ($sec->cluster && isset($clusterNamesMap[$sec->cluster->name])) {
                        $sec->setRelation('cluster', Cluster::find($clusterNamesMap[$sec->cluster->name]));
                    } elseif (isset($clusterNamesMap[$sec->name])) {
                        $sec->setRelation('cluster', Cluster::find($clusterNamesMap[$sec->name]));
                    } else {
                        $possibleName = $oldClusterNames->flip()->get($sec->cluster_id);
                        if ($possibleName && isset($clusterNamesMap[$possibleName])) {
                            $sec->setRelation('cluster', Cluster::find($clusterNamesMap[$possibleName]));
                        }
                    }
                }
                return $sec;
            });
        }

        // --- Step 5: Enrolled students ---
        $studentIds = StudentSectionAssignment::query()
            ->where('section_id', $section->id)
            ->where('academic_year_id', $activeAcademicYearId)
            ->where('semester', $currentSemester)
            ->distinct()
            ->pluck('student_id');

        $students = \App\Models\Student::whereIn('id', $studentIds)->get();
        $enrollments = StudentSectionAssignment::with(['student', 'academicYear'])
            ->where('section_id', $section->id)
            ->where('academic_year_id', $activeAcademicYearId)
            ->where('semester', $currentSemester)
            ->get();

        Log::info('Enrollments fetched', [
            'count' => $enrollments->count(),
            'students' => $students->count(),
        ]);

        // --- Step 6: Section Subjects ---
        $sectionSubjects = SectionSubject::with([
            'assignedSubject.subject',
            'assignedSubject.track',
            'assignedSubject.cluster',
            'employee',
        ])
            ->where('section_id', $section->id)
            ->where('academic_year_id', $activeAcademicYearId)
            ->where('semester', $currentSemester)
            ->get();

        $sectionSubjectsMap = [];
        foreach ($sectionSubjects as $ss) {
            $sectionSubjectsMap[$ss->assigned_subject_id] = $ss;
        }

        Log::info('Section subjects fetched', ['count' => $sectionSubjects->count()]);

        // --- Step 7: Student Subject Assignments (cluster‑safe) ---
        $studentSubjectAssignments = StudentSubjectAssignment::with([
            'assignedSubject.subject',
            'assignedSubject.teachers',
        ])
            ->whereIn('student_id', $studentIds)
            ->where('academic_year_id', $activeAcademicYearId)
            ->where('semester', $currentSemester)
            ->whereHas('student.sectionAssignments', function ($q) use ($section, $activeAcademicYearId, $currentSemester) {
                $q->where('section_id', $section->id)
                  ->where('academic_year_id', $activeAcademicYearId)
                  ->where(function ($sub) use ($currentSemester) {
                      $sub->where('semester', $currentSemester)->orWhereNull('semester');
                  });
            })
            ->get()
            ->unique(fn($ssa) => $ssa->student_id.'-'.$ssa->assigned_subject_id)
            ->values();

        Log::info('StudentSubjectAssignments filtered', [
            'count' => $studentSubjectAssignments->count(),
        ]);

        // --- Step 8: Teachers ---
        $teachers = Employee::whereHas('user', fn($q) => $q->where('role_id', 2))
            ->with(['sectionSubjects', 'advisorySections'])
            ->get();

        Log::info('Teachers loaded', ['count' => $teachers->count()]);

        $student_subject_assignments = $studentSubjectAssignments;

        // --- Step 9: Return view ---
        return view('admin.subject-assignment', compact(
            'section',
            'sections',
            'sectionSubjects',
            'enrollments',
            'academicYears',
            'activeAcademicYearId',
            'currentSemester',
            'student_subject_assignments',
            'students',
            'sectionSubjectsMap',
            'teachers'
        ))->with('currentAcademicYearId', $activeAcademicYearId);
    }

    // --- Error Handling ---
    catch (ModelNotFoundException $e) {
        Log::error('Section not found', [
            'id' => $id,
        ]);
        return redirect()
            ->route('sectionsubjectassign.sectionsubjectassign.sections.index')
            ->withErrors('Section not found.');
    } catch (\Throwable $e) {
        Log::error('Error loading subject assignment page', [
            'user_id' => $request->user()->id ?? null,
            'error'   => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ]);
        return back()->withErrors('An unexpected error occurred. Please contact the administrator.');
    }
}

    /**
     * Reassign a teacher to a section subject
     */
    public function reassignTeacher(Request $request, Section $section, SectionSubject $sectionSubject)
    {
        $request->validate([
            'teacher_id' => 'required|exists:employees,id',
        ]);

        $teacher = Employee::with(['sectionSubjects', 'advisorySections'])->findOrFail($request->teacher_id);

        if ($teacher->total_load >= 6) {
            return back()->withErrors('This teacher already has the maximum load (6).');
        }

        $sectionSubject->employee_id = $teacher->id;
        $sectionSubject->save();

        return back()->with('success', 'Teacher reassigned successfully.');
    }

    /**
     * Assign an elective subject to a section slot + sync to students
     */
    public function assignElective(Request $request, Section $section, SectionSubject $sectionSubject)
    {
        $request->validate([
            'assigned_subject_id' => 'required|exists:assigned_subjects,id',
            'academic_year_id' => 'required',
            'semester' => 'required',
        ]);

        // --- Update the SectionSubject slot ---
        $sectionSubject->update([
            'assigned_subject_id' => $request->assigned_subject_id,
            'academic_year_id' => $request->academic_year_id,
            'semester' => $request->semester,
            'grade_level' => $section->grade_level,
        ]);

        // --- Sync students in this section ---
        $studentIds = StudentSectionAssignment::where('section_id', $section->id)
            ->where('academic_year_id', $request->academic_year_id)
            ->pluck('student_id');

        // ✅ Delete only assignments connected to *this slot*
        StudentSubjectAssignment::whereIn('student_id', $studentIds)
            ->where('academic_year_id', $request->academic_year_id)
            ->where('semester', $request->semester)
            ->where('assigned_subject_id', $sectionSubject->assigned_subject_id)
            ->delete();

        // ✅ Recreate clean assignments for this slot
        foreach ($studentIds as $studentId) {
            StudentSubjectAssignment::updateOrCreate(
                [
                    'student_id' => $studentId,
                    'assigned_subject_id' => $request->assigned_subject_id,
                    'academic_year_id' => $request->academic_year_id,
                    'semester' => $request->semester,
                ],
                [
                    'grade_level' => $section->grade_level,
                ]
            );
        }

        return back()->with('success', 'Elective updated successfully for all students.');
    }

    /**
     * Unassign teacher from a section subject
     */
    public function unassignTeacher(Section $section, SectionSubject $sectionSubject)
    {
        $sectionSubject->employee_id = null;
        $sectionSubject->save();

        return back()->with('success', 'Teacher unassigned successfully.');
    }

    /**
     * Remove an elective (slot cleared + cleanup student assignments)
     */
    public function removeElective(Section $section, SectionSubject $sectionSubject)
    {
        // Ensure it's elective
        if (
            $sectionSubject->assignedSubject &&
            class_basename($sectionSubject->assignedSubject->subject_type) !== 'Elective'
        ) {
            return back()->withErrors('Only elective subjects can be unassigned.');
        }

        // ✅ Delete related student assignments
        StudentSubjectAssignment::where('assigned_subject_id', $sectionSubject->assigned_subject_id)
            ->where('academic_year_id', $sectionSubject->academic_year_id)
            ->where('semester', $sectionSubject->semester)
            ->delete();

        // Reset the SectionSubject slot
        $sectionSubject->update([
            'assigned_subject_id' => null,
            'employee_id' => null,
        ]);

        return back()->with('success', 'Elective subject has been unassigned (slot = TBA).');
    }
}
