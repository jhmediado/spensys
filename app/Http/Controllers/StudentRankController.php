<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;



class StudentRankController extends Controller
{
    public function rankAndSave()
    {
        // Get current academic year and semester
        $currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
        if (!$currentYear) {
            return redirect()->back()->with('error', 'No current academic year found.');
        }

        $today = \Carbon\Carbon::today();



        // Reset all ranks for the current academic year and semester (recommended)
        \App\Models\Student::where('academic_year_id', $currentYear->id)
            ->where('grade_level', '11')
            ->update(['rank' => null]);

        // Compute rank for qualified students
        $students = DB::table('students')
            ->select(
                'id',
                DB::raw("RANK() OVER (
                PARTITION BY track_id, cluster_id, academic_year_id, grade_level
                ORDER BY jhs_average DESC
            ) as computed_rank")
            )
            ->where('academic_year_id', $currentYear->id)
            ->where('grade_level', '11')
            ->where('is_passed', 1)
            ->get();

        // Save ranks for selected students
        foreach ($students as $student) {
            \App\Models\Student::where('id', $student->id)->update(['rank' => $student->computed_rank]);
        }

        return redirect()->route('admin.ranks.view')->with('success', 'Grade 11 student ranks updated for current year and semester!');
    }

    // For the table view
    public function viewRanks(Request $request)
    {
        // Get all academic years for dropdown
        $academicYears = \App\Models\AcademicYear::orderBy('year_label', 'desc')->get();

        // Determine selected year (from query or default current)
        $selectedYear = null;
        if ($request->has('academic_year_id')) {
            $selectedYear = $academicYears->firstWhere('id', $request->academic_year_id);
        } else {
            $selectedYear = \App\Models\AcademicYear::getCurrentAcademicYear();
        }

        if (!$selectedYear) {
            return redirect()->back()->with('error', 'Academic year not found.');
        }

        // Get all ranked Grade 11 students in selected academic year
        $students = Student::with(['cluster', 'track'])
            ->where('academic_year_id', $selectedYear->id)
            ->where('grade_level', '11')
            ->whereNotNull('rank')
            ->orderBy('track_id')
            ->orderBy('cluster_id')
            ->orderBy('rank')
            ->get();

        // Group by track, then by cluster
        $tracks = $students
            ->groupBy('track_id')
            ->map(function ($trackStudents) {
                return $trackStudents->groupBy('cluster_id');
            });

        // Get all UNRANKED Grade 11 students in selected academic year
        $unranked = Student::with(['cluster', 'track'])
            ->where('academic_year_id', $selectedYear->id)
            ->where('grade_level', '11')
            ->whereNull('rank')
            ->get();

        // Get current academic year to compare in view
        $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();

        return view('admin.ranking', compact('students', 'tracks', 'unranked', 'academicYears', 'selectedYear', 'currentAcademicYear'));
    }
}
