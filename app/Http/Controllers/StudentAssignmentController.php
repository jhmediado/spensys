<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\StudentSubjectAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class StudentAssignmentController extends Controller
{
    public function assign(Request $request, $student_id)
    {
        $student = Student::findOrFail($student_id);
        $gradeLevel = $request->input('grade_level', $student->grade_level ?? 11);
        $academicYear = $request->input('academic_year_id', $student->academic_year_id);

        // Use DB transaction for safety
        DB::beginTransaction();
        try {
            $svc = new StudentSubjectAssignmentService();
            $result = $svc->assignSubjectsForYear($student, $gradeLevel, $academicYear);
            DB::commit();
            return response()->json([
                'message' => 'Assignments successful.',
                'data' => $result,
            ]);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Assignment failed: ' . $e->getMessage()
            ], 422);
        }
    }

   
}
