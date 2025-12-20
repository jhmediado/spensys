<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\SectionSubject;
use App\Models\StudentSectionAssignment;
use App\Models\AcademicYear;
use App\Models\Employee; // ✅ Add this if you actually need to fetch teacher details

class TeacherDashboardController extends Controller
{
    public function index()
    {
        // ✅ Get logged-in teacher
        $employee = Auth::user()->employee;

        // ✅ Get current active academic year (optional helper)
        $academicYear = AcademicYear::getCurrentAcademicYear();

        // ✅ Fetch all section-subjects handled by this teacher
        $sectionSubjects = SectionSubject::with(['section', 'assignedSubject.subject'])
            ->where('employee_id', $employee->id)
            ->when($academicYear, fn($q) => $q->where('academic_year_id', $academicYear->id))
            ->get();

        // ✅ Unique section IDs
        $sectionIds = $sectionSubjects->pluck('section_id')->unique();

        // ✅ Count total students across sections
        $totalStudents = StudentSectionAssignment::whereIn('section_id', $sectionIds)
            ->when($academicYear, fn($q) => $q->where('academic_year_id', $academicYear->id))
            ->count();

        // ✅ Count total classes (subjects handled)
        $totalClasses = $sectionSubjects->count();

        return view('teacher.dashboard', [
            'teacher' => $employee, // 👈 renamed for view
            'totalStudents' => $totalStudents,
            'totalClasses' => $totalClasses,
            'sectionSubjects' => $sectionSubjects,
            'academicYear' => $academicYear,
        ]);
    }
}
