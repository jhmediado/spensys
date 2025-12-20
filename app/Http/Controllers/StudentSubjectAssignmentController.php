<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\StudentSectionAssignment;
use App\Models\StudentSubjectAssignment;
use Illuminate\Support\Facades\Auth;

class StudentSubjectAssignmentController extends Controller
{
    public function mySubjectsWeb()
    {
        // 1. Get authenticated user and verify student role
        $user = Auth::user();
        if (
            ! $user
            || $user->role_id != 3
            || ! $user->hasRole('student')
        ) {
            return redirect()->route('login')->withErrors('You must be logged in as a student to view your subjects.');
        }

        // 2. Retrieve the student's record
        $student = Student::where('user_id', $user->id)->first();
        if (! $student) {
            return view('student.my-subjects', [
                'academicYearLabel' => null,
                'subjects' => collect(),
                'sectionAssignments' => collect(),
                'error' => 'Student record not found.',
            ]);
        }

        // 3. Get current academic year
        $academicYear = AcademicYear::getCurrentAcademicYear();
        if (! $academicYear) {
            return view('student.my-subjects', [
                'academicYearLabel' => null,
                'subjects' => collect(),
                'sectionAssignments' => collect(),
                'error' => 'There is no active academic year right now.',
            ]);
        }

        // 4. Get all section assignments for this student in the current academic year, keyed by semester
        $sectionAssignments = StudentSectionAssignment::with('section')
            ->with('section')
            ->where('student_id', $student->id)
            ->where('academic_year_id', $academicYear->id)
            ->get()
            ->keyBy(fn ($item) => strtolower(trim($item->semester))); // e.g., '1st' => Assignment for 1st semester

        // 5. Get subjects assigned to the student for the current academic year
      $subjects = StudentSubjectAssignment::with([
        'assignedSubject.subject',
        'assignedSubject.section',
        'assignedSubject.sectionSubject.employee' // ✅ follow chain to SectionSubject → Employee
    ])
    ->where('student_subject_assignments.student_id', $student->id)
    ->where('student_subject_assignments.academic_year_id', $academicYear->id)
    ->orderByRaw('CAST(grade_level AS SIGNED)')
    ->orderByRaw("CAST(REGEXP_SUBSTR(semester, '[0-9]+') AS SIGNED)")
    ->get()
            ->sortBy(function ($a) {
                // Numeric grade level as primary sort
                $grade = intval($a->grade_level);

                // Normalize semester to a number: "1st", "2nd", etc. => 1, 2, etc.
                $sem = 0;
                if (preg_match('/(\d+)/', $a->semester, $matches)) {
                    $sem = intval($matches[1]);
                }

                // Produce composite integer for sorting, e.g.: 1101 (grade 11, sem1), 1102 (grade 11, sem2)
                return $grade * 100 + $sem;
            })
            ->values();

        // 6. Pass data to the blade view
        return view('student.my-subjects', [
            'academicYearLabel' => $academicYear->year_label,
            'subjects' => $subjects,
            'sectionAssignments' => $sectionAssignments,
            'error' => null,
        ]);
    }
}
