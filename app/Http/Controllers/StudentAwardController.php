<?php

namespace App\Http\Controllers;

use App\Models\StudentAward;
use App\Models\AcademicYear;
use Illuminate\Support\Facades\Auth;

class StudentAwardController extends Controller
{
    public function index()
    {
        $user = Auth::user();


        $student = $user->student ?? null;

        if (!$student) {
            abort(403, 'You do not have access to this page.');
        }

        $studentAwards = StudentAward::with(['academicYear'])
            ->where('student_id', $student->id)
            ->get();

        return view('student.student_awards.index', [
            'studentAwards' => $studentAwards,
            'academicYears' => AcademicYear::all(),
            'student' => $student,
        ]);
    }
}