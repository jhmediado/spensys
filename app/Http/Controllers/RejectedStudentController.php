<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Student;
use Illuminate\Http\Request;

class RejectedStudentController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->input('per_page', 10);

        $students = Student::with([
            'user',
            'currentEnrollment.track',
            'currentEnrollment.cluster',
            'enrollments.track',
            'enrollments.cluster',
        ])
        ->where('is_passed', 0) // 🔴 rejected
        ->whereDoesntHave('enrollments', function ($q) {
            $currentYear = AcademicYear::getCurrentAcademicYear();
            if ($currentYear) {
                $q->where('academic_year_id', $currentYear->id)
                ->where('is_enrolled', true); // ✅ CRITICAL
            }
        })
        ->orderBy('updated_at', 'desc')
        ->paginate($perPage)
        ->withQueryString();
        return view('admin.rejected-students', compact('students', 'perPage'));
    }

    /**
     * Restore rejected student back to pending
     */
    public function restore(Student $student)
    {
        if ($student->is_passed !== 0) {
            return back()->with('error', 'Student is not rejected.');
        }

        $student->update(['is_passed' => null]);

        return back()->with('success', 'Student moved back to pending enrollment requests.');
    }
}


