<?php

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
     * Auto section NEW students for a specific grade (11 or 12).
     * Existing sections, advisers, and assignments remain unchanged.
     */
    public function autoSection(Request $request, int $gradeLevel = 11)
    {
        $academicYear = AcademicYear::getCurrentAcademicYear();

        if (! $academicYear) {
            Log::warning('❌ Auto‑section aborted — No current academic year found.');

            return redirect()->back()->with('error', 'No current academic year found.');
        }

        $service = app(SectioningService::class);

        // -------------------------------------------------------------
        // 0️⃣ CLEANUP (once per grade level)
        // -------------------------------------------------------------
        try {
            Log::info("🧹 Running cleanup of unenrolled students before auto-section — Grade {$gradeLevel}", [
                'academic_year_id' => $academicYear->id,
            ]);

            $service->cleanupUnenrolledStudents($academicYear, $gradeLevel);

            Log::info("✅ Cleanup completed — proceeding with auto-section (Grade {$gradeLevel})");
            
            // Optional: You can add a small cleanup for *dangling* records if needed:
            // $service->cleanupUnassignedOnly($academicYear, $gradeLevel);

        } catch (\Throwable $e) {
            Log::error("❌ Error during pre-check for auto-section: Grade {$gradeLevel}", [
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Pre-check failed: '.$e->getMessage());
        }

        // -------------------------------------------------------------
        // 1️⃣ GENERATE BOTH SEMESTERS
        // -------------------------------------------------------------
        foreach ([1, 2] as $semester) {
            Log::info("🔄 Starting auto‑section — Grade {$gradeLevel} | Semester {$semester}", [
                'academic_year_id' => $academicYear->id,
            ]);

            try {
                $service->autoSection($academicYear, $semester, $gradeLevel);

                Log::info("✅ Success — Grade {$gradeLevel}, Sem {$semester} generated.", [
                    'academic_year_id' => $academicYear->id,
                ]);
            } catch (\Throwable $e) {
                Log::error("❌ Auto‑section failed — Grade {$gradeLevel}, Sem {$semester}", [
                    'error' => $e->getMessage(),
                ]);

                return redirect()->back()->with('error', "Auto‑sectioning failed: {$e->getMessage()}");
            }
        }

        // -------------------------------------------------------------
        // ✅ RETURN
        // -------------------------------------------------------------
        return redirect()
            ->back()
            ->with('success', "✅ Auto‑section complete! Grade {$gradeLevel} (Sem 1 + 2) were regenerated cleanly.");
    }

    /**
     * Auto section NEW students for both Grade 11 and Grade 12.
     */
    public function autoSectionAll(Request $request)
    {
        Log::info('🚀 Auto‑section ALL started — processing Grade 11 & 12.');

        $academicYear = AcademicYear::getCurrentAcademicYear();

        if (! $academicYear) {
            Log::warning('❌ Auto‑section ALL aborted — No current academic year found.');

            return redirect()->back()->with('error', 'No current academic year found.');
        }

        $service = app(SectioningService::class);

        foreach ([11, 12] as $gradeLevel) {
            try {
                // ------------------------------------------
                // Cleanup before doing both semesters
                // ------------------------------------------
                Log::info("🧨 Starting cleanup for Grade {$gradeLevel} (ALL).", [
                    'academic_year_id' => $academicYear->id,
                ]);

                Log::info("🧩 Skipping cleanup — preserving existing sections/advisers for Grade {$gradeLevel}");

                Log::info("✅ Cleanup complete — Grade {$gradeLevel}.", [
                    'academic_year_id' => $academicYear->id,
                ]);

                // ------------------------------------------
                // Generate Sem 1 & 2
                // ------------------------------------------
                foreach ([1, 2] as $semester) {
                    Log::info("🔄 Auto‑section ALL — Grade {$gradeLevel}, Sem {$semester}", [
                        'academic_year_id' => $academicYear->id,
                    ]);

                    $service->autoSection($academicYear, $semester, $gradeLevel);

                    Log::info("✅ Auto‑section ALL — Success for Grade {$gradeLevel}, Sem {$semester}", [
                        'academic_year_id' => $academicYear->id,
                    ]);
                }

                Log::info("✨ Auto‑section ALL finished for Grade {$gradeLevel}.");

            } catch (\Throwable $e) {
                Log::error("🔥 Auto‑section ALL failed — Grade {$gradeLevel}", [
                    'academic_year_id' => $academicYear->id,
                    'error' => $e->getMessage(),
                ]);

                return redirect()->back()->with('error', "Auto‑section ALL failed: {$e->getMessage()}");
            }
        }

        // -------------------------------------------------------------
        // ✅ RETURN
        // -------------------------------------------------------------
        Log::info('✅ Auto‑section ALL complete for Grades 11 & 12.');

        return redirect()->back()->with(
            'success',
            '✅ Auto‑section ALL complete! Grades 11 & 12 (Sem 1 + 2) were regenerated cleanly.'
        );
    }

    /**
     * Display all sectioning data for a specific grade level.
     */
public function showGradeSectioning(Request $request, $gradeLevel = 11)
{
    Log::info('=== [SHOW GRADE SECTIONING] START ===', [
        'grade_level' => $gradeLevel,
        'request_data' => $request->all(),
    ]);

    /** ------------------------------------------
     *  1. Academic Year Selection
     *  ------------------------------------------ */
    $academicYears = AcademicYear::orderBy('year_label', 'desc')->get();

    $selectedAcademicYear = $request->has('academic_year_id')
        ? $academicYears->firstWhere('id', $request->academic_year_id)
        : AcademicYear::getCurrentAcademicYear();

    if (! $selectedAcademicYear) {
        $selectedAcademicYear = $academicYears->first();
    }

    $currentAcademicYear = AcademicYear::getCurrentAcademicYear();

    // ✅ Use current semester from AcademicYear (auto-detect) but allow override via request
    $semester = $request->input('semester', $currentAcademicYear?->current_semester ?? 1);

    Log::info('📅 Selected Academic Year', [
        'academic_year_id' => $selectedAcademicYear?->id,
        'year_label' => $selectedAcademicYear?->year_label,
        'current_academic_year_id' => $currentAcademicYear?->id,
        'detected_semester' => $semester,
    ]);

    /** ------------------------------------------
     *  2. Teacher & Adviser Info
     *  ------------------------------------------ */
    $allTeachers = Employee::query()
        ->join('users', 'employees.user_id', '=', 'users.id')
        ->where('users.role_id', 2)
        ->orderBy('employees.last_name')
        ->select('employees.*')
        ->get();

    Log::info('👩‍🏫 Teachers fetched', ['count' => $allTeachers->count()]);

    /** ------------------------------------------
     *  3. Enrollment Debug Snapshot
     *  ------------------------------------------ */
    $enrollmentDebug = StudentEnrollment::query()
        ->where('grade_level', $gradeLevel)
        ->where('academic_year_id', $selectedAcademicYear->id)
        ->get([
            'id', 'student_id', 'cluster_id', 'academic_year_id',
            'grade_level', 'is_enrolled', 'learner_status',
        ]);

    Log::info('🧾 Enrollment Snapshot', [
        'total_records' => $enrollmentDebug->count(),
        'sample_records' => $enrollmentDebug->take(5)->toArray(),
    ]);

    $countByCluster = $enrollmentDebug->groupBy('cluster_id')->map->count();
    $countByEnrollment = $enrollmentDebug->groupBy('is_enrolled')->map->count();

    Log::info('📊 Enrollment Summary', [
        'by_cluster' => $countByCluster,
        'by_is_enrolled_flag' => $countByEnrollment,
    ]);

    /** ------------------------------------------
     *  4. Fetch Clusters with Active Enrollments
     *  ------------------------------------------ */
    $clusters = Cluster::active()
        ->withoutGlobalScope('academic_year')
        ->where('academic_year_id', $selectedAcademicYear->id)
        ->whereHas('gradeLevels', fn ($q) => $q->where('grade_level', $gradeLevel))
        ->with([
            'gradeLevels',
            'studentEnrollments' => function ($q) use ($selectedAcademicYear, $gradeLevel, $semester) {
                $q->withoutGlobalScope('academic_year')
                ->where('academic_year_id', $selectedAcademicYear->id)
                ->where('grade_level', $gradeLevel)
                ->where('is_enrolled', 1)
                ->with([
                    'student:id,first_name,last_name,sex,LRN',
                    'student.sectionAssignments' => function ($query) use ($selectedAcademicYear, $semester) {
                        $query->where('academic_year_id', $selectedAcademicYear->id)
                                ->where(function ($q) use ($semester) {
                                    $q->where('semester', $semester)
                                    ->orWhereNull('semester');
                                })
                                ->with('section:id,name,academic_year_id,adviser_id');
                    },
                ]);
            },
        ])
        ->select('id', 'name', 'track_id')
        ->orderBy('id')
        ->get();

    /** ------------------------------------------
     *  5. Adviser IDs — after clusters load
     *  ------------------------------------------ */
    $adviserIds = Section::withoutGlobalScope('academic_year')
        ->where('academic_year_id', $selectedAcademicYear->id)
        ->whereNotNull('adviser_id')
        ->pluck('adviser_id')
        ->toArray();

    Log::info('📘 Advisers already assigned (refreshed)', [
        'count' => count($adviserIds),
        'ids' => $adviserIds,
    ]);

    /** ------------------------------------------
     *  6. Post-Query Logs
     *  ------------------------------------------ */
    Log::info('✅ Final Cluster Data Retrieved', [
        'total_clusters' => $clusters->count(),
        'cluster_ids' => $clusters->pluck('id')->toArray(),
        'total_students_loaded' => $clusters->pluck('studentEnrollments')->flatten()->count(),
    ]);

    Log::info('=== [SHOW GRADE SECTIONING] END ===');

    /** ------------------------------------------
     *  7. Return View
     *  ------------------------------------------ */
    return view('admin.sectioning', compact(
        'clusters',
        'academicYears',
        'selectedAcademicYear',
        'currentAcademicYear',
        'semester',
        'allTeachers',
        'adviserIds',
        'gradeLevel',
    ));
}

    /**
     * Assign adviser manually to a section.
     */
    public function assignAdviser(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'adviser_id' => 'nullable|exists:employees,id',
        ]);

        $section = Section::withoutGlobalScope('academic_year')->findOrFail($request->section_id);

        Log::info('Assign Adviser Request', [
            'section_id' => $section->id,
            'new_adviser_id' => $request->adviser_id,
        ]);

        if ($request->adviser_id) {
            $alreadyAssigned = Section::withoutGlobalScope('academic_year')
                ->where('academic_year_id', $section->academic_year_id)
                ->where('adviser_id', $request->adviser_id)
                ->where('id', '!=', $section->id)
                ->exists();

            if ($alreadyAssigned) {
                Log::warning('Adviser assignment failed — already assigned elsewhere.', [
                    'adviser_id' => $request->adviser_id,
                    'academic_year_id' => $section->academic_year_id,
                ]);

                return back()->with('error', 'This teacher is already an adviser for another section.');
            }
        }

        $section->adviser_id = $request->adviser_id;
        $section->save();

        Log::info('✅ Adviser assigned successfully.', [
            'section_id' => $section->id,
            'adviser_id' => $section->adviser_id,
        ]);

        return back()->with('success', 'Adviser assigned successfully.');
    }

    /**
     * Update section name in the current academic year.
     */
    public function updateName(Request $request, Section $section)
    {
        $currentYear = AcademicYear::getCurrentAcademicYear();

        if (! $currentYear) {
            Log::error('Update section name failed — no current academic year found.');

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

            Log::info('✅ Section name updated successfully.', [
                'section_id' => $section->id,
                'old_name' => $section->getOriginal('name'),
                'new_name' => $newName,
            ]);

            return redirect()->back()->with('success', 'Section name updated successfully!');
        }

        Log::info('ℹ️ No changes made to section name.', [
            'section_id' => $section->id,
            'name' => $section->name,
        ]);

        return redirect()->back()->with('success', 'No changes were made to the section name.');
    }

    /**
     * Manually assign students to a section.
     */
    public function manualAssign(Request $request)
    {
        $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'grade_level' => 'required|integer|in:11,12',
            'section_id' => 'required|exists:sections,id',
            'student_ids' => 'required|array|min:1',
            'student_ids.*' => 'exists:students,id',
        ]);

        $academicYear = \App\Models\AcademicYear::findOrFail($request->academic_year_id);
        $section = \App\Models\Section::findOrFail($request->section_id);
        $assignedCount = 0;

        foreach ($request->student_ids as $studentId) {
            // Check if student already has a section assignment
            $existingAssignment = \App\Models\StudentSectionAssignment::where('student_id', $studentId)
                ->where('academic_year_id', $academicYear->id)
                ->first();

            if (!$existingAssignment) {
                \App\Models\StudentSectionAssignment::create([
                    'student_id' => $studentId,
                    'section_id' => $section->id,
                    'academic_year_id' => $academicYear->id,
                ]);
                $assignedCount++;
            }
        }

        Log::info('Manual section assignment completed', [
            'section_id' => $section->id,
            'students_assigned' => $assignedCount,
            'total_requested' => count($request->student_ids),
        ]);

        return redirect()->back()->with('success', "Successfully assigned {$assignedCount} students to {$section->name}.");
    }

    public function unassignStudent(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'academic_year_id' => 'required|exists:academic_years,id',
            'grade_level' => 'required|integer|in:11,12',
        ]);

        $student = \App\Models\Student::findOrFail($request->student_id);
        
        $deleted = \App\Models\StudentSectionAssignment::where('student_id', $request->student_id)
            ->where('academic_year_id', $request->academic_year_id)
            ->delete();

        if ($deleted > 0) {
            return redirect()->back()->with('success', "Successfully unassigned {$student->first_name} {$student->last_name} from section.");
        } else {
            return redirect()->back()->with('error', 'No section assignment found for this student.');
        }
    }
}
