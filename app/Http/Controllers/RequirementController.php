<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Requirement;
use App\Models\StudentRequirement;
use App\Models\Student;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class RequirementController extends Controller
{
    public function pass(Request $request, StudentRequirement $requirement)
    {
        $requirement->is_passed = 1;
        $requirement->save();

        // Update student status after marking requirement passed
        $this->updateStudentPassedStatus($requirement->student_id);

        return response()->json([
            'success' => true,
            'is_passed' => $requirement->is_passed,
            'message' => 'Requirement marked as passed.'
        ]);
    }

    public function togglePass(Request $request, StudentRequirement $requirement)
    {
        try {
            // Require password confirmation
            $request->validate([
                'password' => ['required', 'current_password'],
            ]);
        } catch (ValidationException $e) {
            return response()->json(['success' => false, 'msg' => 'invalid_password'], 403);
        }

        Log::info('togglePass called', [
            'route_parameter_requirement' => $request->route('requirement'),
            'requirement_object' => $requirement,
            'request_data' => $request->all()
        ]);

        if (!$requirement) {
            Log::warning('togglePass: requirement not found', [
                'route_parameter_requirement' => $request->route('requirement')
            ]);
            return response()->json(['success' => false, 'msg' => 'Not found.']);
        }

        // Toggle requirement
        $requirement->is_passed = !$requirement->is_passed;
        $requirement->save();

        // Update student passed status each time
        $this->updateStudentPassedStatus($requirement->student_id);

        return response()->json([
            'success' => true,
            'is_passed' => (bool) $requirement->is_passed,
        ]);
    }

    /**
     * Check all requirements of a student and update their `is_passed` status.
     */
    // private function updateStudentPassedStatus($studentId)
    // {
    //     $student = Student::find($studentId);

    //     if (!$student) {
    //         Log::warning("updateStudentPassedStatus: Student ID {$studentId} not found.");
    //         return;
    //     }

    //     // Determine how many files are needed
    //     $requiredFiles = ($student->learners_status === 'Transferee') ? 3 : 4;

    //     // Count passed requirements
    //     $passedCount = StudentRequirement::where('student_id', $studentId)
    //         ->where('is_passed', true)
    //         ->count();

    //     // Total requirements uploaded
    //     $totalCount = StudentRequirement::where('student_id', $studentId)->count();

    //     Log::info("updateStudentPassedStatus for student {$studentId}", [
    //         'learners_status' => $student->learners_status,
    //         'required_files' => $requiredFiles,
    //         'total_uploaded' => $totalCount,
    //         'passed_count' => $passedCount,
    //     ]);

    //     // Logic: only mark student as passed if they have uploaded the required number of files and all are passed
    //     if ($totalCount >= $requiredFiles && $passedCount >= $requiredFiles) {
    //         $student->is_passed = true;
    //     } else {
    //         $student->is_passed = false;
    //     }
    //     $student->save();
    // }


    public function updateStudentPassedStatus($studentId)
    {
        $student = \App\Models\Student::find($studentId);

        if (!$student) return;

        // Determine required files
        $requiredFiles = ($student->learners_status === 'Transferee') ? 3 : 4;

        $passedCount = \App\Models\StudentRequirement::where('student_id', $studentId)
            ->where('is_passed', true)
            ->count();

        $totalCount = \App\Models\StudentRequirement::where('student_id', $studentId)->count();

        // Only mark student passed if requirement count is satisfied
        if ($totalCount >= $requiredFiles && $passedCount >= $requiredFiles) {
            $student->is_passed = true;
        } else {
            $student->is_passed = false;
        }
        $student->save();
    }
}
