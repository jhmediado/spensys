<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Student;
use Illuminate\Http\Request;

class AwardController extends Controller
{
    // public function create(Student $student)
    // {
    //     $academicYear = AcademicYear::getCurrentAcademicYear();

    //     return view('teacher.awards.create', compact('student', 'academicYear'));
    // }

    public function store(Request $request, Student $student)
    {
        $academicYear = AcademicYear::getCurrentAcademicYear();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:Academic,Extra Curricular',
        ]);

        $student->awards()->create([
            'academic_year_id' => $academicYear->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
        ]);

        return redirect()->route('teacher.advisory-list')->with('success', 'Award added successfully!');
    }
}
