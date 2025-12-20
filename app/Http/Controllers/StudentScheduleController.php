<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\SectionSubject;
use App\Models\SectionSubjectSchedule;
use Illuminate\Http\Request;

class StudentScheduleController extends Controller
{
    /** Show the Tailwind + Alpine calendar view */
    public function index()
    {
        return view('student.schedule');
    }

    /** Return JSON for the calendar view to fetch */
  public function json(Request $request)
{
    $student = auth()->user()->student;

    $academicYear = AcademicYear::getCurrentAcademicYear();
    if (!$academicYear) {
        return response()->json(['message' => 'No active academic year found.'], 404);
    }

    // Build data for both semesters
    $semesters = ['1','2'];
    $result = [];

    foreach ($semesters as $semester) {
        $section = $student->section()
            ->wherePivot('academic_year_id', $academicYear->id)
            ->wherePivot('semester', $semester)
            ->first();

        if (!$section) {
            $result[$semester] = ['subjects' => [], 'scheduleItems' => []];
            continue;
        }

        $sectionSubjects = SectionSubject::with(['assignedSubject.subject','teacher'])
            ->where('section_id', $section->id)
            ->where('academic_year_id', $academicYear->id)
            ->where('semester', $semester)
            ->get();

        $subjects = $sectionSubjects->map(function ($ss) {
            $assigned = $ss->assignedSubject;
            $subjectModel = $assigned?->subject;
            $title = ($assigned && $assigned->subject_type === 'App\\Models\\CoreSubject')
                     ? optional($subjectModel)->title : null;
            $name  = ($assigned && $assigned->subject_type === 'App\\Models\\Elective')
                     ? optional($subjectModel)->name  : null;

            return [
                'id' => $ss->id,
                'name' => $name,
                'title' => $title,
                'teacher' => $ss->teacher
                    ? trim($ss->teacher->first_name . ' ' . $ss->teacher->last_name)
                    : 'Unassigned',
            ];
        });

        $scheduleItems = SectionSubjectSchedule::whereIn('section_subject_id', $sectionSubjects->pluck('id'))
            ->get()
            ->map(fn($i) => [
                'id' => $i->id,
                'section_subject_id' => $i->section_subject_id,
                'day_of_week' => ucfirst($i->day_of_week),
                'start_time' => $i->start_time,
                'end_time' => $i->end_time,
            ]);

        $result[$semester] = [
            'subjects'       => $subjects->values(),
            'scheduleItems'  => $scheduleItems->values(),
        ];
    }

    return response()->json([
        'academic_year' => $academicYear->year_label ?? 'N/A',
        'semesters'     => $result,
    ]);
}
}