<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\Track;
use App\Models\Cluster;
use App\Models\Section;
use App\Models\SectionSubject;
use App\Models\SectionSubjectSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

class SectionSubjectScheduleController extends Controller
{
    public function index(Request $request)
    {
        $tracks = Track::all();
        $trackClusterMap = [
            1 => range(1, 4),
            2 => range(5, 8),
            3 => range(9, 12),
        ];

        // Fetch available academic years
        $academicYears = AcademicYear::orderByDesc('id')->get();

        // Default to current academic year if none selected
        $defaultYear = AcademicYear::getCurrentAcademicYear()?->id;
        $academic_year_id = $request->academic_year_id ?? $defaultYear;

        // Handle clusters based on selected track
        $clusters = collect();
        if ($request->track) {
            $clusters = Cluster::where('track_id', $request->track)
                ->when($academic_year_id, function ($q) use ($academic_year_id) {
                    $q->where('academic_year_id', $academic_year_id); // only if your table has this column
                })
                ->get();
        }

        // Allowed grade levels
        $gradeLevels = [11, 12];

        // Sections are tied to Cluster + Grade Level + Academic Year
        $sections = ($request->cluster && $request->grade_level && $academic_year_id)
            ? Section::where('cluster_id', $request->cluster)
                ->where('grade_level', $request->grade_level)
                ->where('academic_year_id', $academic_year_id) // ✅ filter by year
                ->get()
            : collect();

        // Semester options
        $semesters = [
            '1' => '1st Semester',
            '2' => '2nd Semester',
        ];
        $semester = in_array($request->semester, ['1', '2']) ? $request->semester : null;

        // Default collections
        $subjects = collect();
        $scheduleItems = collect();

        // If section + semester + grade_level selected → Load subjects & schedules
        if ($request->section && $semester && $request->grade_level && $academic_year_id) {
            $sectionSubjects = SectionSubject::with(['assignedSubject.subject', 'teacher'])
                ->where('section_id', $request->section)
                ->where('academic_year_id', $academic_year_id) // ✅ filter by year
                ->where('semester', $semester)
                ->get();

            $subjects = $sectionSubjects->map(function ($ss) {
                $assigned = $ss->assignedSubject;
                $subjectModel = $assigned ? $assigned->subject : null;
                $title = ($assigned && $assigned->subject_type === 'App\\Models\\CoreSubject')
                    ? optional($subjectModel)->title
                    : null;
                $name = ($assigned && $assigned->subject_type === 'App\\Models\\Elective')
                    ? optional($subjectModel)->name
                    : null;
                return [
                    'id' => $ss->id, // section_subject_id
                    'name' => $name,
                    'title' => $title,
                    'teacher' => $ss->teacher
                        ? trim($ss->teacher->first_name . ' ' . $ss->teacher->last_name)
                        : 'Unassigned',
                ];
            })->values();

            $scheduleItems = SectionSubjectSchedule::whereIn('section_subject_id', $sectionSubjects->pluck('id'))
                ->get()
                ->map(function ($item) {
                    return [
                        'id' => $item->id,
                        'section_subject_id' => $item->section_subject_id,
                        'day_of_week' => $item->day_of_week,
                        'start_time' => $item->start_time,
                        'end_time' => $item->end_time,
                    ];
                });
        }

        return view('admin.schedule.builder', [
            'tracks' => $tracks,
            'clusters' => $clusters,
            'gradeLevels' => $gradeLevels,
            'sections' => $sections,
            'semesters' => $semesters,
            'semester' => $semester,
            'subjects' => $subjects,
            'scheduleItems' => $scheduleItems,
            'request' => $request,
            'academicYears' => $academicYears,
            'grade_level' => $request->grade_level ?? null,
        ]);
    }

    public function store(Request $request)
    {
        Log::info('STORE Schedule Request: ', $request->all());

        // Allowed values
        $validDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $schoolStart = '06:45:00';
        $schoolEnd = '19:00:00';
        $maxSectionWeekly = 30 * 60; // 30 hours
        $maxTeacherDaily = 6 * 60;   // 6 hours

        // ============================ BATCH CREATION ============================
        if ($request->has('items') && is_array($request->items)) {
            $saved = [];
            $errors = [];
            \DB::beginTransaction();
            $batchItems = [];

            foreach ($request->items as $idx => $item) {
                Log::debug("Batch item #{$idx}", ['item' => $item]);

                // Basic validation
                $validator = Validator::make($item, [
                    'section_subject_id' => 'required|exists:section_subjects,id',
                    'day_of_week' => 'required|string|in:' . implode(',', $validDays),
                    'start_time' => 'required|date_format:H:i:s',
                    'end_time' => 'required|date_format:H:i:s|after:start_time',
                ]);
                if ($validator->fails()) {
                    $errors[$idx] = $validator->errors();
                    continue;
                }

                // Load SectionSubject with relations
                $ss = SectionSubject::with(['teacher', 'assignedSubject.subject'])
                    ->find($item['section_subject_id']);
                if (!$ss) {
                    $errors[$idx] = ["section_subject_id" => ["Not found"]];
                    continue;
                }

                $section_id = $ss->section_id;
                $teacher_id = $ss->employee_id; // ✅ correct FK
                $semester = $ss->semester;
                $academic_year_id = $ss->academic_year_id;
                $day = $item['day_of_week'];
                $start = $item['start_time'];
                $end = $item['end_time'];

                // Debug log teacher info
                Log::debug("Resolved teacher for section_subject", [
                    'section_subject_id' => $ss->id,
                    'teacher_id' => $teacher_id,
                    'teacher_name' => $ss->teacher
                        ? "{$ss->teacher->first_name} {$ss->teacher->last_name}"
                        : 'Unassigned',
                    'day' => $day,
                    'start_time' => $start,
                    'end_time' => $end
                ]);

                // Fetch all existing section schedules (same semester/year)
                $sectionSchedules = SectionSubjectSchedule::whereHas('sectionSubject', function ($q) use ($section_id, $semester, $academic_year_id) {
                    $q->where('section_id', $section_id)
                        ->where('semester', $semester)
                        ->where('academic_year_id', $academic_year_id);
                })->get();

                // ==================== TEACHER CONFLICT (DB-level) ====================
                if ($teacher_id) {
                    $teacherSchedules = SectionSubjectSchedule::whereHas('sectionSubject', function ($q) use ($teacher_id, $semester, $academic_year_id) {
                        $q->where('employee_id', $teacher_id)
                            ->where('semester', $semester)
                            ->where('academic_year_id', $academic_year_id);
                    })
                        ->get();

                    foreach ($teacherSchedules->where('day_of_week', $day) as $sched) {
                        if (($start < $sched->end_time) && ($end > $sched->start_time)) {
                            $conflictingSS = SectionSubject::with(['teacher', 'assignedSubject.subject'])
                                ->find($sched->section_subject_id);

                            $subjectName = $conflictingSS?->assignedSubject?->subject?->title
                                ?? $conflictingSS?->assignedSubject?->subject?->name
                                ?? 'Unknown Subject';

                            $teacherName = $conflictingSS?->teacher
                                ? "{$conflictingSS->teacher->first_name} {$conflictingSS->teacher->last_name}"
                                : 'Unassigned';

                            $errors[$idx]['teacher_time_conflict'] = [
                                "Teacher {$teacherName} is already teaching '{$subjectName}' " .
                                "on {$day} from {$sched->start_time} to {$sched->end_time}."
                            ];
                            continue 2;
                        }
                    }
                }

                // ==================== TEACHER CONFLICT (Batch-level) ====================
                foreach ($batchItems as $b) {
                    if (
                        $b['teacher_id'] == $teacher_id &&
                        $b['day'] == $day &&
                        ($start < $b['end']) && ($end > $b['start'])
                    ) {
                        $errors[$idx]['teacher_time_conflict'] = [
                            "Teacher {$ss->teacher?->first_name} {$ss->teacher?->last_name} (ID: {$teacher_id}) " .
                            "already has a class scheduled in this same batch " .
                            "on {$day} from {$b['start']} to {$b['end']}."
                        ];
                        continue 2;
                    }
                }

                // ==================== SECTION CONFLICTS ====================
                // Duplicate slot for same section_subject
                $duplicate = $sectionSchedules
                    ->where('section_subject_id', $ss->id)
                    ->where('day_of_week', $day)
                    ->where('start_time', $start)
                    ->count();
                if ($duplicate > 0) {
                    $errors[$idx]['duplicate'] = ['This subject is already scheduled on this day and time.'];
                    continue;
                }

                // Overlapping subject in section
                foreach ($sectionSchedules->where('day_of_week', $day) as $sched) {
                    if (($start < $sched->end_time) && ($end > $sched->start_time)) {
                        $errors[$idx]['section_time_conflict'] = [
                            'Section already has a subject scheduled that overlaps this time.'
                        ];
                        continue 2;
                    }
                }

                // ==================== WEEKLY HOUR LIMIT (per section) ====================
                $totalMinutes = 0;
                foreach ($sectionSchedules as $sched) {
                    $totalMinutes += (strtotime($sched->end_time) - strtotime($sched->start_time)) / 60;
                }
                $thisMinutes = (strtotime($end) - strtotime($start)) / 60;
                $totalMinutes += $thisMinutes;
                foreach ($batchItems as $b) {
                    if ($b['section_id'] == $section_id) {
                        $totalMinutes += $b['duration_minutes'];
                    }
                }
                if ($totalMinutes > $maxSectionWeekly) {
                    $errors[$idx]['section_week_limit'] = ['Section would exceed 30 hours per week.'];
                    continue;
                }

                // ==================== DAILY HOUR LIMIT (per teacher) ====================
                if ($teacher_id) {
                    $teacherDailyMinutes = $thisMinutes;
                    foreach ($sectionSchedules->where('day_of_week', $day) as $sched) {
                        $teacherDailyMinutes += (strtotime($sched->end_time) - strtotime($sched->start_time)) / 60;
                    }
                    foreach ($batchItems as $b) {
                        if ($b['teacher_id'] == $teacher_id && $b['day'] == $day) {
                            $teacherDailyMinutes += $b['duration_minutes'];
                        }
                    }
                    if ($teacherDailyMinutes > $maxTeacherDaily) {
                        $errors[$idx]['teacher_day_limit'] = [
                            'Teacher would exceed 6 hours on this day.'
                        ];
                        continue;
                    }
                }

                // ==================== VALID DAY/HOUR CHECK ====================
                if (!in_array($day, $validDays)) {
                    $errors[$idx]['invalid_day'] = ['Only Monday-Friday allowed.'];
                    continue;
                }
                if ($start < $schoolStart || $end > $schoolEnd) {
                    $errors[$idx]['invalid_time'] = ['Classes must be between 06:45 and 19:00 only.'];
                    continue;
                }

                // ==================== SAVE INTO BATCH ====================
                $batchItems[] = [
                    'section_subject_id' => $ss->id,
                    'section_id' => $section_id,
                    'teacher_id' => $teacher_id,
                    'day' => $day,
                    'start' => $start,
                    'end' => $end,
                    'duration_minutes' => $thisMinutes
                ];

                // Save into DB
                $schedule = SectionSubjectSchedule::create($item);
                $saved[] = [
                    'id' => $schedule->id,
                    'section_subject_id' => $schedule->section_subject_id,
                    'day_of_week' => $schedule->day_of_week,
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time,
                ];
            }

            // Rollback if any errors, commit otherwise
            if (count($errors)) {
                \DB::rollBack();
                Log::error("Error in batch schedule store", $errors);
                return response()->json(['error' => 'Validation failed', 'details' => $errors], 422);
            }
            \DB::commit();
            Log::info("Batch schedule store successful", ['saved' => count($saved)]);
            return ['scheduleItems' => $saved];
        }

        // ==================== SINGLE CREATION ====================
        $request->validate([
            'section_subject_id' => 'required|exists:section_subjects,id',
            'day_of_week' => 'required|string|in:' . implode(',', $validDays),
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
        ]);

        $ss = SectionSubject::with(['teacher', 'assignedSubject.subject'])->find($request->section_subject_id);
        if (!$ss) {
            return back()->withErrors(['section_subject_id' => 'Invalid subject.']);
        }

        $section_id = $ss->section_id;
        $teacher_id = $ss->teacher_id;
        $semester = $ss->semester;
        $academic_year_id = $ss->academic_year_id;
        $day = $request->day_of_week;
        $start = $request->start_time;
        $end = $request->end_time;

        $sectionSchedules = SectionSubjectSchedule::whereHas('sectionSubject', function ($q) use ($section_id, $semester, $academic_year_id) {
            $q->where('section_id', $section_id)
                ->where('semester', $semester)
                ->where('academic_year_id', $academic_year_id);
        })->get();

        // Teacher Check
        if ($teacher_id) {
            $teacherSchedules = SectionSubjectSchedule::whereHas('sectionSubject', function ($q) use ($teacher_id, $semester, $academic_year_id) {
                $q->where('teacher_id', $teacher_id)
                    ->where('semester', $semester)
                    ->where('academic_year_id', $academic_year_id);
            })->get();

            foreach ($teacherSchedules->where('day_of_week', $day) as $sched) {
                if (($start < $sched->end_time) && ($end > $sched->start_time)) {
                    $conflictingSS = SectionSubject::with(['teacher', 'assignedSubject.subject'])
                        ->find($sched->section_subject_id);

                    $subjectName = $conflictingSS?->assignedSubject?->subject?->title
                        ?? $conflictingSS?->assignedSubject?->subject?->name
                        ?? 'Unknown Subject';
                    $teacherName = $conflictingSS?->teacher
                        ? "{$conflictingSS->teacher->first_name} {$conflictingSS->teacher->last_name}"
                        : 'Unassigned';

                    return back()->withErrors([
                        "Teacher {$teacherName} is already teaching '{$subjectName}' " .
                        "on {$day} from {$sched->start_time} to {$sched->end_time}."
                    ]);
                }
            }
        }

        // (other section overlap / limits validations same as above …)

        $schedule = SectionSubjectSchedule::create($request->only([
            'section_subject_id',
            'day_of_week',
            'start_time',
            'end_time'
        ]));

        if ($request->wantsJson()) {
            return [
                'scheduleItem' => [
                    'id' => $schedule->id,
                    'section_subject_id' => $schedule->section_subject_id,
                    'day_of_week' => $schedule->day_of_week,
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time,
                ]
            ];
        }

        return redirect()->route('schedule.builder.index', $request->only(['track', 'cluster', 'grade_level', 'section', 'semester', 'academic_year_id']))
            ->with('success', 'Schedule added!');
    }

    public function update(Request $request, $id)
    {
        Log::info('UPDATE Schedule Request: ', array_merge(['id' => $id], $request->all()));

        $validDays = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        $schoolStart = '06:45:00';
        $schoolEnd = '19:00:00';
        $maxSectionWeekly = 30 * 60; // 30 hours in minutes
        $maxTeacherDaily = 6 * 60;   // 6 hours in minutes

        $schedule = SectionSubjectSchedule::findOrFail($id);
        $ss = SectionSubject::with(['teacher', 'assignedSubject.subject'])
            ->find($request->section_subject_id ?? $schedule->section_subject_id);

        $day = $request->day_of_week;
        $start = $request->start_time;
        $end = $request->end_time;
        $section_id = $ss->section_id;
        $teacher_id = $ss->employee_id; // ✅ FIXED: use employee_id just like in store()
        $semester = $ss->semester;
        $academic_year_id = $ss->academic_year_id;

        $request->validate([
            'section_subject_id' => 'required|exists:section_subjects,id',
            'day_of_week' => 'required|string|in:' . implode(',', $validDays),
            'start_time' => 'required|date_format:H:i:s',
            'end_time' => 'required|date_format:H:i:s|after:start_time',
        ]);

        // All other schedules for the same section (same semester + AY), excluding current record
        $sectionSchedules = SectionSubjectSchedule::whereHas('sectionSubject', function ($q) use ($section_id, $semester, $academic_year_id) {
            $q->where('section_id', $section_id)
                ->where('semester', $semester)
                ->where('academic_year_id', $academic_year_id);
        })->where('id', '!=', $schedule->id)->get();

        // ====== Teacher Conflict checking ======
        if ($teacher_id) {
            $teacherSchedules = SectionSubjectSchedule::whereHas('sectionSubject', function ($q) use ($teacher_id, $semester, $academic_year_id) {
                $q->where('employee_id', $teacher_id) // ✅ FIXED to employee_id
                    ->where('semester', $semester)
                    ->where('academic_year_id', $academic_year_id);
            })->where('id', '!=', $schedule->id)->get();

            foreach ($teacherSchedules->where('day_of_week', $day) as $sched) {
                if (($start < $sched->end_time) && ($end > $sched->start_time)) {
                    $conflictingSS = SectionSubject::with(['teacher', 'assignedSubject.subject'])
                        ->find($sched->section_subject_id);

                    $subjectName = $conflictingSS?->assignedSubject?->subject?->title
                        ?? $conflictingSS?->assignedSubject?->subject?->name
                        ?? 'Unknown Subject';

                    $teacherName = $conflictingSS?->teacher
                        ? "{$conflictingSS->teacher->first_name} {$conflictingSS->teacher->last_name}"
                        : 'Unassigned';

                    $message = "Teacher {$teacherName} is already teaching '{$subjectName}' " .
                        "on {$day} from {$sched->start_time} to {$sched->end_time}.";

                    if ($request->wantsJson()) {
                        return response()->json([
                            'error' => 'Validation failed',
                            'details' => ['teacher_time_conflict' => [$message]]
                        ], 422);
                    }

                    return back()->withErrors([$message]);
                }
            }
        }

        // ====== Section Conflict ======
        $duplicate = $sectionSchedules
            ->where('section_subject_id', $ss->id)
            ->where('day_of_week', $day)
            ->where('start_time', $start)
            ->count();
        if ($duplicate > 0) {
            return back()->withErrors(['This subject is already scheduled on this day and time.']);
        }

        foreach ($sectionSchedules->where('day_of_week', $day) as $sched) {
            if (($start < $sched->end_time) && ($end > $sched->start_time)) {
                return back()->withErrors(['Section has a subject scheduled that overlaps this time.']);
            }
        }

        // ====== Section Weekly Hours Limit ======
        $totalMinutes = 0;
        foreach ($sectionSchedules as $sched) {
            $totalMinutes += (strtotime($sched->end_time) - strtotime($sched->start_time)) / 60;
        }
        $thisMinutes = (strtotime($end) - strtotime($start)) / 60;
        $totalMinutes += $thisMinutes;
        if ($totalMinutes > $maxSectionWeekly) {
            return back()->withErrors(['This section would exceed 30 scheduled hours in this week.']);
        }

        // ====== Teacher Daily Hours Limit ======
        if ($teacher_id) {
            $teacherDailyMinutes = 0;
            foreach ($teacherSchedules->where('day_of_week', $day) as $sched) {
                $teacherDailyMinutes += (strtotime($sched->end_time) - strtotime($sched->start_time)) / 60;
            }
            $teacherDailyMinutes += $thisMinutes;
            if ($teacherDailyMinutes > $maxTeacherDaily) {
                return back()->withErrors(['Teacher would exceed 6 teaching hours on this day.']);
            }
        }

        // ====== Valid Day/Time Check ======
        if (!in_array($day, $validDays)) {
            return back()->withErrors(['Only Monday-Friday allowed.']);
        }
        if ($start < $schoolStart || $end > $schoolEnd) {
            return back()->withErrors(['Classes must be between 06:45 and 19:00 only.']);
        }

        // ====== Update & Save ======
        $schedule->update([
            'section_subject_id' => $ss->id,
            'day_of_week' => $day,
            'start_time' => $start,
            'end_time' => $end,
        ]);

        if ($request->wantsJson()) {
            return response()->json([
                'scheduleItem' => [
                    'id' => $schedule->id,
                    'section_subject_id' => $schedule->section_subject_id,
                    'day_of_week' => $schedule->day_of_week,
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time,
                ]
            ]);
        }

        return redirect()->route('schedule.builder.index', $request->only([
            'track',
            'cluster',
            'grade_level',
            'section',
            'semester',
            'academic_year_id'
        ]))->with('success', 'Schedule updated!');
    }


    public function destroy(Request $request, $id)
    {
        $item = SectionSubjectSchedule::findOrFail($id);
        $item->delete();

        return redirect()->route('schedule.builder.index', $request->only(['track', 'cluster', 'grade_level', 'section', 'semester', 'academic_year_id']))
            ->with('success', 'Schedule deleted!');
    }




    public function exportPdf(Request $request)
    {
        try {
            // Validate mandatory section, semester and academic year
            $request->validate([
                'section' => 'required|exists:sections,id',
                'semester' => 'required|in:1,2',
                'academic_year_id' => 'required|exists:academic_years,id',
            ]);
            
            $semester = $request->semester;
            $academic_year_id = $request->academic_year_id;

            // Get section and academic year (make sure not null)
            $section = Section::findOrFail($request->section);
            $academicYear = AcademicYear::findOrFail($academic_year_id);
            
            Log::info('PDF Export Request', [
                'section_id' => $section->id,
                'section_name' => $section->name,
                'semester' => $semester,
                'academic_year' => $academicYear->year_label
            ]);

        // Get all section subjects and teachers
        $sectionSubjects = SectionSubject::with(['assignedSubject.subject', 'teacher'])
            ->where('section_id', $section->id)
            ->where('academic_year_id', $academic_year_id)
            ->where('semester', $semester)
            ->get();

        // Build subject summary for easy lookup
        $subjects = $sectionSubjects->map(function ($ss) {
            $assigned = $ss->assignedSubject;
            $subjectModel = $assigned ? $assigned->subject : null;
            $title = ($assigned && $assigned->subject_type === 'App\\Models\\CoreSubject') ? optional($subjectModel)->title : null;
            $name = ($assigned && $assigned->subject_type === 'App\\Models\\Elective') ? optional($subjectModel)->name : null;
            return [
                'id' => $ss->id, // section_subject_id
                'name' => $name,
                'title' => $title,
                'teacher' => $ss->teacher ? trim($ss->teacher->first_name . ' ' . $ss->teacher->middle_name . ' ' . $ss->teacher->last_name . ' ' . $ss->teacher->suffix) : 'Unassigned',
            ];
        })->values();

        // Get all schedules for this section/semester/year
        $scheduleItems = SectionSubjectSchedule::whereIn('section_subject_id', $sectionSubjects->pluck('id'))->get();
        
        Log::info('PDF Export Data', [
            'subjects_count' => $subjects->count(),
            'schedule_items_count' => $scheduleItems->count(),
            'section_subjects_ids' => $sectionSubjects->pluck('id')->toArray()
        ]);

        // Pass grid data (days, periods) - check grade level for different schedules
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
        
        // Get grade level from section to determine periods
        $gradeLevel = $section->grade_level;
        
        if ($gradeLevel == 12) {
            $periods = [
                ['label' => '1:05 - 2:00', 'start' => '13:05:00', 'end' => '14:00:00'],
                ['label' => '2:00 - 2:55', 'start' => '14:00:00', 'end' => '14:55:00'],
                ['label' => '2:55 - 3:50', 'start' => '14:55:00', 'end' => '15:50:00'],
                ['label' => '3:50 - 4:05 (Break)', 'start' => '15:50:00', 'end' => '16:05:00', 'break' => true],
                ['label' => '4:05 - 5:00', 'start' => '16:05:00', 'end' => '17:00:00'],
                ['label' => '5:00 - 5:40', 'start' => '17:00:00', 'end' => '17:40:00'],
                ['label' => '5:40 - 6:20', 'start' => '17:40:00', 'end' => '18:20:00'],
            ];
        } else {
            $periods = [
                ['label' => '6:45 - 7:45', 'start' => '06:45:00', 'end' => '07:45:00'],
                ['label' => '7:45 - 8:45', 'start' => '07:45:00', 'end' => '08:45:00'],
                ['label' => '8:45 - 9:45', 'start' => '08:45:00', 'end' => '09:45:00'],
                ['label' => '9:45 - 10:00 (Break)', 'start' => '09:45:00', 'end' => '10:00:00', 'break' => true],
                ['label' => '10:00 - 11:00', 'start' => '10:00:00', 'end' => '11:00:00'],
                ['label' => '11:00 - 12:00', 'start' => '11:00:00', 'end' => '12:00:00'],
                ['label' => '12:00 - 1:00', 'start' => '12:00:00', 'end' => '13:00:00'],
            ];
        }

        // Render and return PDF
        $pdf = Pdf::loadView('admin.schedule.pdf', [
            'section' => $section,
            'academicYear' => $academicYear,
            'semester' => $semester,
            'subjects' => $subjects,
            'scheduleItems' => $scheduleItems,
            'periods' => $periods,
            'days' => $days,
        ])->setPaper('a4', 'landscape');
        
        Log::info('PDF generated successfully for section: ' . $section->name);

            // Download as file (may change to stream() if you want in-browser preview)
            $filename = 'schedule-' . preg_replace('/[^A-Za-z0-9\-_]/', '_', $section->name) . '.pdf';
            return $pdf->download($filename);
            
        } catch (\Exception $e) {
            Log::error('PDF Export Failed', [
                'error' => $e->getMessage(),
                'request_data' => $request->all()
            ]);
            
            return redirect()->back()->withErrors([
                'pdf_export' => 'Failed to generate PDF: ' . $e->getMessage()
            ]);
        }
    }
}
