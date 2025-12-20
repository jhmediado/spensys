<?php

namespace App\Http\Controllers;

use App\Models\SectionSubject;
use App\Models\Setting;
use App\Models\StudentSubjectAssignment;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeInputController extends Controller
{
    // public function sections()
    // {
    //     $employeeId = Auth::user()->employee->id;
    //     $sectionSubjects = SectionSubject::with(['section', 'assignedSubject.subject', 'academicYear'])
    //         ->where('employee_id', $employeeId)
    //         ->orderByDesc('academic_year_id')
    //         ->orderBy('semester')
    //         ->get();

    //     $settings = Setting::first();
    //     // $now = \Carbon\Carbon::now();
    //     // dd([
    //     //     'now' => $now->toDateTimeString(),
    //     //     'q1_start' => $settings->q1_start ? \Carbon\Carbon::parse($settings->q1_start)->toDateTimeString() : null,
    //     //     'q1_end' => $settings->q1_end ? \Carbon\Carbon::parse($settings->q1_end)->toDateTimeString() : null,
    //     //     'q2_start' => $settings->q2_start ? \Carbon\Carbon::parse($settings->q2_start)->toDateTimeString() : null,
    //     //     'q2_end' => $settings->q2_end ? \Carbon\Carbon::parse($settings->q2_end)->toDateTimeString() : null,
    //     //     'q3_start' => $settings->q3_start ? \Carbon\Carbon::parse($settings->q3_start)->toDateTimeString() : null,
    //     //     'q3_end' => $settings->q3_end ? \Carbon\Carbon::parse($settings->q3_end)->toDateTimeString() : null,
    //     //     'q4_start' => $settings->q4_start ? \Carbon\Carbon::parse($settings->q4_start)->toDateTimeString() : null,
    //     //     'q4_end' => $settings->q4_end ? \Carbon\Carbon::parse($settings->q4_end)->toDateTimeString() : null,
    //     // ]);
    //     return view('teacher.gradeinput', compact('sectionSubjects', 'settings'));
    // }

   public function sections(Request $request)
    {
        $employeeId = Auth::user()->employee->id;

        // Use either the selected year, or the model's current year
        $academicYearId = $request->input('academic_year_id')
            ?? \App\Models\AcademicYear::getCurrentAcademicYear()?->id;

        // ✅ Determine which semester we are viewing
        $currentSemester = (int) ($request->input('semester')
            ?? \App\Models\AcademicYear::getCurrentAcademicYear()?->current_semester
            ?? 1); // default to 1st semester

        // ✅ Filter subjects by selected semester
        $sectionSubjects = SectionSubject::with(['section', 'assignedSubject.subject', 'academicYear'])
            ->where('employee_id', $employeeId)
            ->when($academicYearId, fn ($q) => $q->where('academic_year_id', $academicYearId))
            ->when($currentSemester, fn ($q) => $q->where('semester', $currentSemester))
            ->orderByDesc('academic_year_id')
            ->orderBy('semester')
            ->get();

        $settings = Setting::first();

        return view('teacher.gradeinput', [
            'sectionSubjects' => $sectionSubjects,
            'settings' => $settings,
            'academicYearId' => $academicYearId,
            'academicYears' => \App\Models\AcademicYear::orderByDesc('id')->get(),
            'currentSemester' => $currentSemester, // ✅ pass to Blade
        ]);
    }

    public function students(SectionSubject $sectionSubject)
    {
        $this->authorizeSectionSubject($sectionSubject);

        $yearId = $sectionSubject->academic_year_id
            ?? \App\Models\AcademicYear::getCurrentAcademicYear()?->id;
        $sectionId = $sectionSubject->section_id;

        \Log::info('=== students() START ===', [
            'section_subject_id' => $sectionSubject->id,
            'assigned_subject_id' => $sectionSubject->assigned_subject_id,
            'section_id' => $sectionId,
            'academic_year_id' => $yearId,
            'semester' => $sectionSubject->semester,
            'grade_level' => $sectionSubject->grade_level,
        ]);

        // 1️⃣ Fetch only students from this section
        $studentIds = \App\Models\StudentSectionAssignment::query()
            ->where('section_id', $sectionId)
            ->where('academic_year_id', $yearId)
            ->where('semester', $sectionSubject->semester)
            ->pluck('student_id');

        \Log::info('StudentSectionAssignments', [
            'count' => $studentIds->count(),
            'student_ids' => $studentIds->toArray(),
        ]);

        // 2️⃣ Fetch subject assignments for those students + verify section ownership
        $allAssignments = StudentSubjectAssignment::with('student')
            ->whereIn('student_id', $studentIds)
            ->where('academic_year_id', $yearId)
            ->where('semester', $sectionSubject->semester)
            ->where('grade_level', $sectionSubject->grade_level)
            ->where('assigned_subject_id', $sectionSubject->assigned_subject_id)
            ->whereHas('student.sectionAssignments', function ($q) use ($sectionId, $yearId, $sectionSubject) {
                $q->where('section_id', $sectionId)
                    ->where('academic_year_id', $yearId)
                    ->where(function ($sub) use ($sectionSubject) {
                        $sub->where('semester', $sectionSubject->semester)
                            ->orWhereNull('semester');
                    });
            })
            ->get();

        \Log::info('StudentSubjectAssignments (filtered)', [
            'count' => $allAssignments->count(),
            'sample' => $allAssignments->take(5)->pluck('student_id'),
        ]);

        // 3️⃣ Group by gender
        $male = $allAssignments->filter(fn ($a) => strtolower($a->student->sex) === 'male')
            ->map(fn ($a) => [
                'id' => $a->id,
                'student' => trim("{$a->student->last_name}, {$a->student->first_name} {$a->student->middle_name}"),
                'sex' => $a->student->sex,
                'LRN' => $a->student->LRN,
                'q1' => $a->q1,
                'q2' => $a->q2,
                'q3' => $a->q3,
                'q4' => $a->q4,
            ]);

        $female = $allAssignments->filter(fn ($a) => strtolower($a->student->sex) === 'female')
            ->map(fn ($a) => [
                'id' => $a->id,
                'student' => trim("{$a->student->last_name}, {$a->student->first_name} {$a->student->middle_name}"),
                'sex' => $a->student->sex,
                'LRN' => $a->student->LRN,
                'q1' => $a->q1,
                'q2' => $a->q2,
                'q3' => $a->q3,
                'q4' => $a->q4,
            ]);

        \Log::info('📋 Final student dataset prepared', [
            'male_count' => $male->count(),
            'female_count' => $female->count(),
            'section' => $sectionSubject->section->name,
            'semester' => $sectionSubject->semester,
            'academic_year' => $yearId,
        ]);

        // 4️⃣ Return clean JSON
        return response()->json([
            'subject' => [
                'name' => $sectionSubject->assignedSubject->subject->name ?? null,
                'title' => $sectionSubject->assignedSubject->subject->title ?? null,
                'section' => $sectionSubject->section->name,
                'grade_level' => $sectionSubject->grade_level,
                'semester' => $sectionSubject->semester,
                'year' => $sectionSubject->academicYear->year_label ?? null,
            ],
            'students' => [
                'male' => array_values($male->toArray()),
                'female' => array_values($female->toArray()),
            ],
        ]);
    }

    public function gradesUpdate(Request $request, SectionSubject $sectionSubject)
    {

        $this->authorizeSectionSubject($sectionSubject);

        $settings = Setting::first();
        $activeQuarter = $this->getActiveQuarter($settings);

        if (! $activeQuarter) {
            return response()->json(['success' => false, 'message' => 'No active grading period.'], 403);
        }

        $grades = $request->input('grades', []);

        foreach ($grades as $assignmentId => $set) {
            foreach ($set as $q => $val) {
                if ($q === $activeQuarter) {
                    StudentSubjectAssignment::where('id', $assignmentId)->update([$q => $val]);
                }
            }
        }

        return response()->json(['success' => true, 'quarter' => $activeQuarter]);
    }

    protected function authorizeSectionSubject($sectionSubject)
    {
        $user = \Auth::user();
        $teacher = $user->employee;

        $isTeacher = ($sectionSubject->employee_id === $teacher->id);

        \Log::info('🔐 Auth check (by section_subject)', [
            'user_id' => $user->id,
            'employee_id' => $teacher?->id,
            'section_subject_id' => $sectionSubject->id,
            'section_subject_employee_id' => $sectionSubject->employee_id,
            'authorized' => $isTeacher,
        ]);

        abort_unless($isTeacher, 403, 'Unauthorized Subject Access');
    }

    /**
     * Determine which grading quarter is currently active based on settings using Carbon.
     */
    protected function getActiveQuarter($settings)
    {
        if (! $settings) {
            return null;
        }

        $today = \Carbon\Carbon::today();

        if (
            $settings->q1_start && $settings->q1_end &&
            $today->between(\Carbon\Carbon::parse($settings->q1_start)->startOfDay(), \Carbon\Carbon::parse($settings->q1_end)->endOfDay())
        ) {
            return 'q1';
        }
        if (
            $settings->q2_start && $settings->q2_end &&
            $today->between(\Carbon\Carbon::parse($settings->q2_start)->startOfDay(), \Carbon\Carbon::parse($settings->q2_end)->endOfDay())
        ) {
            return 'q2';
        }
        if (
            $settings->q3_start && $settings->q3_end &&
            $today->between(\Carbon\Carbon::parse($settings->q3_start)->startOfDay(), \Carbon\Carbon::parse($settings->q3_end)->endOfDay())
        ) {
            return 'q3';
        }
        if (
            $settings->q4_start && $settings->q4_end &&
            $today->between(\Carbon\Carbon::parse($settings->q4_start)->startOfDay(), \Carbon\Carbon::parse($settings->q4_end)->endOfDay())
        ) {
            return 'q4';
        }

        return null;
    }

    public function exportStudentPdf(Request $request, SectionSubject $sectionSubject)
    {
        $this->authorizeSectionSubject($sectionSubject);

        $academicYearId = $sectionSubject->academic_year_id;
        $sectionId = $sectionSubject->section_id;
        $assignedSubjectId = $sectionSubject->assigned_subject_id;
        $semester = (int) $sectionSubject->semester;

        \Log::info('🟩 [ExportStudentPdf] Start', [
            'section_subject_id' => $sectionSubject->id,
            'section_id' => $sectionId,
            'assigned_subject_id' => $assignedSubjectId,
            'academic_year_id' => $academicYearId,
            'semester' => $semester,
        ]);

        /**
         * ✅ Step 1:
         * Get all students officially enrolled in this SECTION + AY + SEMESTER.
         */
        $studentIds = \App\Models\StudentSectionAssignment::query()
            ->where('section_id', $sectionId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->distinct()
            ->pluck('student_id');

        \Log::info('👥 [ExportStudentPdf] Student IDs from section/semester', [
            'section_id' => $sectionId,
            'academic_year_id' => $academicYearId,
            'semester' => $semester,
            'student_count' => $studentIds->count(),
            'sample' => $studentIds->take(10)->toArray(),
        ]);

        /**
         * ✅ Step 2:
         * Narrow down to students who are also enrolled in this specific SUBJECT
         * (same assigned_subject_id, academic_year_id, and semester).
         */
        $assignments = \App\Models\StudentSubjectAssignment::with('student')
            ->whereIn('student_id', $studentIds)
            ->where('assigned_subject_id', $assignedSubjectId)
            ->where('academic_year_id', $academicYearId)
            ->where('semester', $semester)
            ->get()
            ->filter(fn ($a) => $a->student !== null);

        \Log::info('🎯 [ExportStudentPdf] Filtered for subject', [
            'total_enrolled_in_subject' => $assignments->count(),
            'assigned_subject_id' => $assignedSubjectId,
            'sample' => $assignments->take(5)->map(fn ($a) => [
                'student_id' => $a->student->id,
                'name' => "{$a->student->last_name}, {$a->student->first_name}",
                'q1' => $a->q1,
                'q2' => $a->q2,
                'q3' => $a->q3,
                'q4' => $a->q4,
            ]),
        ]);

        /**
         * ✅ Step 3:
         * Prepare students array for PDF.
         */
        $students = $assignments->map(function ($a) {
            return [
                'student' => trim("{$a->student->last_name}, {$a->student->first_name} {$a->student->middle_name}"),
                'sex' => $a->student->sex ?? 'N/A',
                'LRN' => $a->student->LRN ?? 'N/A',
                'q1' => $a->q1,
                'q2' => $a->q2,
                'q3' => $a->q3,
                'q4' => $a->q4,
            ];
        })
            ->sortBy([
                fn ($a, $b) => strcmp(strtolower($a['sex']), strtolower($b['sex'])),
                fn ($a, $b) => strcmp(strtolower($a['student']), strtolower($b['student'])),
            ])->values()->all();

        \Log::info('🎓 [ExportStudentPdf] Prepared students list', [
            'count' => count($students),
            'sample_students' => collect($students)->take(5),
        ]);

        /**
         * ✅ Step 4:
         * Prepare metadata
         */
        $sectionName = $sectionSubject->section->name ?? '-';
        $subjectEntity = optional($sectionSubject->assignedSubject)->subject;
        $subjectName = $subjectEntity->name ?? $subjectEntity->title ?? '-';
        $subjectTitle = "{$subjectName} - {$sectionName}";
        $showGrades = $request->boolean('grades', false);

        $employee = $sectionSubject->employee;
        $teacherName = $employee
            ? trim(collect([
                $employee->first_name,
                $employee->middle_name,
                $employee->last_name,
                $employee->suffix,
            ])->filter()->implode(' '))
            : '-';
        $schoolYear = $sectionSubject->academicYear->year_label ?? '-';

        \Log::info('📚 [ExportStudentPdf] Subject Metadata', [
            'subject_name' => $subjectName,
            'section_name' => $sectionName,
            'teacher' => $teacherName,
            'academic_year' => $schoolYear,
            'semester' => $semester,
            'show_grades' => $showGrades,
        ]);

        /**
         * ✅ Step 5:
         * Generate and return PDF
         */
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'teacher.student-pdf',
            compact('students', 'sectionName', 'teacherName', 'subjectTitle', 'schoolYear', 'showGrades')
        )->setPaper('a4', 'portrait');

        $filename = \Illuminate\Support\Str::slug(
            $subjectTitle.($showGrades ? '-with-grades' : '-students')
        ).'.pdf';

        \Log::info('📥 [ExportStudentPdf] PDF ready', [
            'filename' => $filename,
            'students_included' => count($students),
        ]);

        return $pdf->download($filename);
    }
}
