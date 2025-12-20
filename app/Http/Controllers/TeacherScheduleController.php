<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SectionSubject;
use App\Models\AcademicYear;
use Barryvdh\DomPDF\Facade\Pdf;

class TeacherScheduleController extends Controller
{
    public function showSchedule(Request $request)
    {
        $user = $request->user();
        if ($user->role_id != 2) {
            abort(403, 'You are not authorized.');
        }
        $employee = $user->employee;
        if (!$employee) {
            abort(404, "Employee record not found.");
        }

        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];

        // Get all years/semesters the teacher has for dropdowns
        $availableYears = SectionSubject::where('employee_id', $employee->id)
            ->select('academic_year_id', 'semester')
            ->distinct()
            ->orderBy('academic_year_id', 'desc')
            ->get();

        // You might need to get the related AcademicYear records for display
        $academicYearRecords = \App\Models\AcademicYear::whereIn('id', $availableYears->pluck('academic_year_id'))->get()->keyBy('id');

        // Get default from function, or use the latest available if no "current":
        $currentYearObj = AcademicYear::getCurrentAcademicYear();
        $defaultYearId = $currentYearObj ? $currentYearObj->id : ($availableYears->first()->academic_year_id ?? null);

        $yearId = $request->get('academic_year_id', $defaultYearId);

        // Now pick the default semester: If "current" has sem, use it, else use the first for that year.
        $defaultSem = null;
        if ($currentYearObj) {
            $today = now()->toDateString();
            $defaultSem = ($currentYearObj->sem1_start_date <= $today && $currentYearObj->sem1_end_date >= $today) ? 1 : (($currentYearObj->sem2_start_date <= $today && $currentYearObj->sem2_end_date >= $today) ? 2 : null);
        }
        // fallback
        $firstSem = $availableYears->where('academic_year_id', $yearId)->pluck('semester')->first();
        $semester = $request->get('semester', $defaultSem ?? $firstSem);

        // Get only what is available for this teacher for the homepage
        $sectionSubjects = SectionSubject::with([
            'schedules',
            'section',
            'assignedSubject.subject',
        ])
            ->where('employee_id', $employee->id)
            ->where('academic_year_id', $yearId)
            ->where('semester', $semester)
            ->get();

        // Build weekly schedule array w/ subject details
        $scheduleByDay = [];
        foreach ($weekdays as $weekday) {
            $scheduleByDay[$weekday] = [];
        }
        foreach ($sectionSubjects as $ss) {
            foreach ($ss->schedules as $sched) {
                $assigned = $ss->assignedSubject;
                $subjectObj = $assigned->subject;
                if ($subjectObj instanceof \App\Models\CoreSubject) {
                    $subjectName  = $subjectObj->title;
                    $subjectCode  = $subjectObj->code;
                    $subjectType  = 'Core';
                } elseif ($subjectObj instanceof \App\Models\Elective) {
                    $subjectName  = $subjectObj->name;
                    $subjectCode  = null;
                    $subjectType  = 'Elective';
                } else {
                    $subjectName = 'Unknown Subject';
                    $subjectType = '';
                    $subjectCode = null;
                }
                $scheduleByDay[$sched->day_of_week][] = [
                    'section'      => $ss->section->name,
                    'grade_level'  => $ss->grade_level ?? $assigned->grade_level,
                    'subject'      => $subjectName,
                    'subject_type' => $subjectType,
                    'subject_code' => $subjectCode,
                    'start_time'   => $sched->start_time,
                    'end_time'     => $sched->end_time,
                ];
            }
        }

        // Time boundaries
        $allEntries = collect($scheduleByDay)->flatten(1);
        $timePoints = $allEntries->reduce(function ($carry, $item) {
            $carry[] = $item['start_time'];
            $carry[] = $item['end_time'];
            return $carry;
        }, []);
        $uniqueTimes = collect($timePoints)->unique()->sort()->values();

        // Subjects plotted: show type/code/grade
        $subjectsPlotted = $allEntries->map(function ($item) {
            $label = $item['subject'];
            if ($item['subject_type'] === 'Core' && $item['subject_code']) {
                $label = "{$item['subject_code']} - {$item['subject']}";
            }
            if ($item['grade_level']) {
                $label .= " (G{$item['grade_level']})";
            }
            return $label;
        })->unique();

        return view('teacher.schedule', [
            'scheduleByDay'      => $scheduleByDay,
            'weekdays'           => $weekdays,
            'timeSlots'          => $uniqueTimes,
            'subjectsPlotted'    => $subjectsPlotted,
            'selectedYear'       => $yearId,
            'selectedSem'        => $semester,
            'availableYears'     => $availableYears,
            'academicYearRecords' => $academicYearRecords,
        ]);
    }

    public function exportPdf(Request $request)
    {
        // The logic below MATCHES your showSchedule logic, so you can dry-code by extracting it to a private method if needed.

        $user = $request->user();
        if ($user->role_id != 2) abort(403, 'You are not authorized.');
        $employee = $user->employee;
        if (!$employee) abort(404, "Employee record not found.");

        $weekdays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $availableYears = SectionSubject::where('employee_id', $employee->id)
            ->select('academic_year_id', 'semester')
            ->distinct()
            ->orderBy('academic_year_id', 'desc')
            ->get();
        $academicYearRecords = \App\Models\AcademicYear::whereIn('id', $availableYears->pluck('academic_year_id'))->get()->keyBy('id');
        $currentYearObj = \App\Models\AcademicYear::getCurrentAcademicYear();
        $defaultYearId = $currentYearObj ? $currentYearObj->id : ($availableYears->first()->academic_year_id ?? null);
        $yearId = $request->get('academic_year_id', $defaultYearId);

        $defaultSem = null;
        if ($currentYearObj) {
            $today = now()->toDateString();
            $defaultSem = ($currentYearObj->sem1_start_date <= $today && $currentYearObj->sem1_end_date >= $today) ? 1 : (($currentYearObj->sem2_start_date <= $today && $currentYearObj->sem2_end_date >= $today) ? 2 : null);
        }
        $firstSem = $availableYears->where('academic_year_id', $yearId)->pluck('semester')->first();
        $semester = $request->get('semester', $defaultSem ?? $firstSem);

        $sectionSubjects = SectionSubject::with([
            'schedules',
            'section',
            'assignedSubject.subject',
        ])
            ->where('employee_id', $employee->id)
            ->where('academic_year_id', $yearId)
            ->where('semester', $semester)
            ->get();

        $scheduleByDay = [];
        foreach ($weekdays as $weekday) $scheduleByDay[$weekday] = [];
        foreach ($sectionSubjects as $ss) {
            foreach ($ss->schedules as $sched) {
                $assigned = $ss->assignedSubject;
                $subjectObj = $assigned->subject;
                if ($subjectObj instanceof \App\Models\CoreSubject) {
                    $subjectName = $subjectObj->title;
                    $subjectCode = $subjectObj->code;
                    $subjectType = 'Core';
                } elseif ($subjectObj instanceof \App\Models\Elective) {
                    $subjectName = $subjectObj->name;
                    $subjectCode = null;
                    $subjectType = 'Elective';
                } else {
                    $subjectName = 'Unknown Subject';
                    $subjectType = '';
                    $subjectCode = null;
                }
                $scheduleByDay[$sched->day_of_week][] = [
                    'section'      => $ss->section->name,
                    'grade_level'  => $ss->grade_level ?? $assigned->grade_level,
                    'subject'      => $subjectName,
                    'subject_type' => $subjectType,
                    'subject_code' => $subjectCode,
                    'start_time'   => $sched->start_time,
                    'end_time'     => $sched->end_time,
                ];
            }
        }

        $allEntries = collect($scheduleByDay)->flatten(1);
        $timePoints = $allEntries->reduce(function ($carry, $item) {
            $carry[] = $item['start_time'];
            $carry[] = $item['end_time'];
            return $carry;
        }, []);
        $uniqueTimes = collect($timePoints)->unique()->sort()->values();

        $subjectsPlotted = $allEntries->map(function ($item) {
            $label = $item['subject'];
            if ($item['subject_type'] === 'Core' && $item['subject_code']) {
                $label = "{$item['subject_code']} - {$item['subject']}";
            }
            if ($item['grade_level']) {
                $label .= " (G{$item['grade_level']})";
            }
            return $label;
        })->unique();

        $pdf = Pdf::loadView('teacher.schedule-pdf', [
            'scheduleByDay'      => $scheduleByDay,
            'weekdays'           => $weekdays,
            'timeSlots'          => $uniqueTimes,
            'subjectsPlotted'    => $subjectsPlotted,
            'selectedYear'       => $yearId,
            'selectedSem'        => $semester,
            'academicYearRecords' => $academicYearRecords,
            'teacherFirstName'   => $employee->first_name,
            'teacherMiddleName'  => $employee->middle_name,
            'teacherLastName'    => $employee->last_name,
            'teacherSuffix'      => $employee->suffix,
        ])->setPaper('a4', 'landscape'); // landscape looks best for schedule tables

        $fullname = trim($employee->first_name . ' ' . ($employee->middle_name ? $employee->middle_name . ' ' : '') . $employee->last_name . ($employee->suffix ? ' ' . $employee->suffix : ''));
        $filename = "Weekly-Schedule-{$fullname}-{$yearId}-S{$semester}.pdf";

        return $pdf->download($filename);
    }
}
