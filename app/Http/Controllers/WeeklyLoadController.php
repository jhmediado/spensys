<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;

class WeeklyLoadController extends Controller
{
    // Academic Grade 11
    public function academicG11(Request $request)
    {
        $validated = $request->validate([
            'core_subjects' => 'integer|min:1|max:10',
            'core_subject_hours' => 'integer|min:1',
            'core_semesters' => 'integer|min:1',
            'electives_taken' => 'integer|min:0',
            'elective_hours' => 'integer|min:1',
            'elective_semesters' => 'integer|min:1',
        ]);

        $coreSubjects = $validated['core_subjects'] ?? 5;
        $coreSubjectHours = $validated['core_subject_hours'] ?? 160;
        $coreSemesters = $validated['core_semesters'] ?? 2;
        $electivesTaken = $validated['electives_taken'] ?? 4;
        $electiveHours = $validated['elective_hours'] ?? 80;
        $electiveSemesters = $validated['elective_semesters'] ?? 1;

        $coreWeeks = $coreSemesters * 20;
        $electiveWeeks = $electiveSemesters * 20;
        $coreSubjectHoursPerWeek = ($coreSubjects * $coreSubjectHours) / $coreWeeks;
        $academicElectiveHoursPerWeek = ($electivesTaken * $electiveHours) / $electiveWeeks;
        $totalWeeklyHours = $coreSubjectHoursPerWeek + $academicElectiveHoursPerWeek;

        if ($totalWeeklyHours > 30) {
            return response()->json([
                'status' => 'overload',
                'message' => "Grade 11 Academic: Overload. Spread electives across semesters.",
                'total_weekly_hours' => round($totalWeeklyHours, 2)
            ], 422);
        }

        return response()->json([
            'status' => 'ok',
            'total_weekly_hours' => round($totalWeeklyHours, 2)
        ], 200);
    }

    // Academic Grade 12
    public function academicG12(Request $request)
    {
        $validated = $request->validate([
            'electives_taken' => 'integer|min:0',
            'elective_hours' => 'integer|min:1',
            'elective_semesters' => 'integer|min:1',
            'field_experience_hours' => 'integer|min:0',
            'field_experience_weeks' => 'integer|min:1',
        ]);

        $electivesTaken = $validated['electives_taken'] ?? 5;
        $electiveHours = $validated['elective_hours'] ?? 80;
        $electiveSemesters = $validated['elective_semesters'] ?? 1;
        $fieldExperienceHours = $validated['field_experience_hours'] ?? 0;
        $fieldExperienceWeeks = $validated['field_experience_weeks'] ?? 0;

        $academicElectiveHoursPerWeek = ($electivesTaken * $electiveHours) / ($electiveSemesters * 20);
        $fieldExperienceHoursPerWeek = $fieldExperienceWeeks > 0 ? $fieldExperienceHours / $fieldExperienceWeeks : 0;
        $totalWeeklyHours = $academicElectiveHoursPerWeek + $fieldExperienceHoursPerWeek;

        if ($totalWeeklyHours > 30) {
            return response()->json([
                'status' => 'overload',
                'message' => "Grade 12 Academic: Overload. Adjust electives or Field Experience.",
                'total_weekly_hours' => round($totalWeeklyHours, 2)
            ], 422);
        }

        return response()->json([
            'status' => 'ok',
            'total_weekly_hours' => round($totalWeeklyHours, 2)
        ], 200);
    }

    // TechPro Grade 11
    public function techProG11(Request $request)
    {
        $validated = $request->validate([
            'core_subjects' => 'integer|min:1|max:10',
            'core_subject_hours' => 'integer|min:1',
            'core_semesters' => 'integer|min:1',
            'tech_pro_electives_taken' => 'integer|min:0|max:1',
            'tech_pro_elective_hours' => 'integer|min:1',
            'tech_pro_elective_semesters' => 'integer|min:1',
        ]);

        $coreSubjects = $validated['core_subjects'] ?? 5;
        $coreSubjectHours = $validated['core_subject_hours'] ?? 160;
        $coreSemesters = $validated['core_semesters'] ?? 2;
        $techProElectivesTaken = $validated['tech_pro_electives_taken'] ?? 1;
        $techProElectiveHours = $validated['tech_pro_elective_hours'] ?? 320;
        $techProElectiveSemesters = $validated['tech_pro_elective_semesters'] ?? 2;

        $coreWeeks = $coreSemesters * 20;
        $techProElectiveWeeks = $techProElectiveSemesters * 20;

        $coreSubjectHoursPerWeek = ($coreSubjects * $coreSubjectHours) / $coreWeeks;
        $techProElectiveHoursPerWeek = ($techProElectiveHours * $techProElectivesTaken) / $techProElectiveWeeks;

        $totalWeeklyHours = $coreSubjectHoursPerWeek + $techProElectiveHoursPerWeek;

        if ($totalWeeklyHours > 30) {
            return response()->json([
                'status' => 'overload',
                'message' => "Grade 11 TechPro: Overload. Do not load more than 1 elective.",
                'total_weekly_hours' => round($totalWeeklyHours, 2)
            ], 422);
        }

        return response()->json([
            'status' => 'ok',
            'total_weekly_hours' => round($totalWeeklyHours, 2)
        ], 200);
    }

    // TechPro Grade 12
    public function techProG12(Request $request)
    {
        $validated = $request->validate([
            'tech_pro_electives_taken' => 'integer|min:0|max:1',
            'tech_pro_elective_hours' => 'integer|min:1',
            'tech_pro_elective_semesters' => 'integer|min:1',
            'immersion_hours' => 'integer|min:0',
            'immersion_weeks' => 'integer|min:1',
        ]);

        $techProElectivesTaken = $validated['tech_pro_electives_taken'] ?? 1;
        $techProElectiveHours = $validated['tech_pro_elective_hours'] ?? 320;
        $techProElectiveSemesters = $validated['tech_pro_elective_semesters'] ?? 1;
        $immersionHours = $validated['immersion_hours'] ?? 320;
        $immersionWeeks = $validated['immersion_weeks'] ?? 8;

        $techProElectiveWeeks = $techProElectiveSemesters * 20;
        $techProElectiveHoursPerWeek = ($techProElectiveHours * $techProElectivesTaken) / $techProElectiveWeeks;

        $immersionHoursPerWeek = $immersionWeeks > 0 ? $immersionHours / $immersionWeeks : 0;

        // If immersion is full-time (40+ hrs/week), only count immersion
        if ($immersionHoursPerWeek >= 40) {
            return response()->json([
                'status' => 'full_immersion',
                'message' => "Full-time immersion: skip other subjects during this period.",
                'total_weekly_hours' => round($immersionHoursPerWeek, 2)
            ], 200);
        }

        $totalWeeklyHours = $techProElectiveHoursPerWeek + $immersionHoursPerWeek;

        if ($totalWeeklyHours > 30) {
            return response()->json([
                'status' => 'overload',
                'message' => "Grade 12 TechPro: Overload. Adjust elective or immersion schedule.",
                'total_weekly_hours' => round($totalWeeklyHours, 2)
            ], 422);
        }

        return response()->json([
            'status' => 'ok',
            'total_weekly_hours' => round($totalWeeklyHours, 2)
        ], 200);
    }
}
