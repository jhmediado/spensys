<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Track;
use App\Models\Cluster;
use App\Models\Section;
use App\Models\SectionSubject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TeacherSubjectController extends Controller
{
    public function index()
    {
        $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();
        $currentAcademicYearId = $currentAcademicYear ? $currentAcademicYear->id : null;

        $teachers = Employee::whereHas('user', function ($q) {
            $q->where('role_id', 2);
        })
            ->withCount(['sectionSubjects as teaching_load'])
            ->with(['advisedSections:id,name,adviser_id'])
            ->orderBy('last_name')
            ->get();

        foreach ($teachers as $teacher) {
            $baseLoad = $teacher->teaching_load;
            $isAdviser = false;
            if ($currentAcademicYearId) {
                $isAdviser = \App\Models\Section::where('adviser_id', $teacher->id)
                    ->whereHas('cluster', function ($q) use ($currentAcademicYearId) {
                        $q->where('academic_year_id', $currentAcademicYearId);
                    })
                    ->exists();
            }
            $teacher->is_adviser = $isAdviser;
            $teacher->adviser_load = $isAdviser ? 1 : 0;
            $teacher->teaching_load = $baseLoad + ($isAdviser ? 1 : 0);
            $teacher->max_load = 6;
            // Debug log (optional)
            // \Log::info("Teacher: {$teacher->first_name} {$teacher->last_name} is adviser?={$isAdviser} teaching_load={$teacher->teaching_load}");
        }

        $sectionSubjects = SectionSubject::with([
            'section',
            'assignedSubject.track',
            'assignedSubject.cluster',
            'assignedSubject.subject',
            'assignedSubject.academicYear'
        ])
        ->whereHas('assignedSubject', function($q) use ($currentAcademicYearId) {
            if ($currentAcademicYearId) {
                $q->where('academic_year_id', $currentAcademicYearId);
            }
        })
        ->get();

        $tracks = Track::all();
        $clusters = Cluster::with('track')
            ->where('is_active', true)
            ->where('academic_year_id', $currentAcademicYearId)
            ->get();

        return view('admin.teachersubject-matrix', compact(
            'teachers',
            'sectionSubjects',
            'tracks',
            'clusters'
        ));
    }

    /**
     * Save bulk assignments from AlpineJS.
     */
    public function matrixStore(Request $request)
    {
        $assignments = $request->input('assignments', []);

        // Validate: build a per-teacher subject count
        $teacherCounts = [];
        foreach ($assignments as $item) {
            if ($item['employee_id']) {
                $teacherCounts[$item['employee_id']] = ($teacherCounts[$item['employee_id']] ?? 0) + 1;
            }
        }
        // Check adviser limits, assuming 5 for advisers, 6 otherwise.
        foreach ($teacherCounts as $teacherId => $count) {
            $teacher = Employee::find($teacherId);
            $isAdviser = $teacher->advisedSections()->exists();
            $max = $isAdviser ? 5 : 6;
            if ($count > $max) {
                $msg = $isAdviser
                    ? "{$teacher->first_name} {$teacher->last_name} exceeded max adviser load (5 allowed)."
                    : "{$teacher->first_name} {$teacher->last_name} exceeded max load (6 allowed).";
                return response()->json(['error' => $msg], 422);
            }
        }

        // Update all section_subject assignments and the teacher_subject pivot table
        foreach ($assignments as $item) {
            $sectionSubject = SectionSubject::find($item['id']);

            if ($item['employee_id']) {
                // Assign teacher
                $sectionSubject->employee_id = $item['employee_id'];
                $sectionSubject->save();

                // Insert/update the teacher_subject pivot table properly
                if ($sectionSubject->assigned_subject_id) {
                    // 1. Try to "claim" an existing row where employee_id is NULL for this assigned_subject_id
                    $updated = DB::table('teacher_subject')
                        ->where('assigned_subject_id', $sectionSubject->assigned_subject_id)
                        ->whereNull('employee_id')
                        ->update([
                            'employee_id' => $sectionSubject->employee_id,
                            'updated_at' => now(),
                        ]);

                    if (!$updated) {
                        // 2. If no null-row, insert or update as usual
                        DB::table('teacher_subject')->updateOrInsert(
                            [
                                'employee_id' => $sectionSubject->employee_id,
                                'assigned_subject_id' => $sectionSubject->assigned_subject_id,
                            ],
                            [
                                'updated_at' => now(),
                                'created_at' => now(),
                            ]
                        );
                    }
                }
            } else {
                // Unassign teacher
                $oldEmployeeId = $sectionSubject->employee_id;
                $sectionSubject->employee_id = null;
                $sectionSubject->save();

                // Instead of delete, set employee_id in the pivot to null (if allowed by schema)
                DB::table('teacher_subject')
                    ->where('assigned_subject_id', $sectionSubject->assigned_subject_id)
                    ->where('employee_id', $oldEmployeeId)
                    ->update(['employee_id' => null, 'updated_at' => now()]);
            }
        }

        return ['success' => true];
    }

    /**
     * AJAX: Return latest teachers (with teaching_load) & all sectionSubject assignments.
     */
    // public function apiDashboardInfo()
    // {
    //     // Get the current academic year (can be null!)
    //     $currentAcademicYear = \App\Models\AcademicYear::getCurrentAcademicYear();
    //     $currentAcademicYearId = $currentAcademicYear ? $currentAcademicYear->id : null;

    //     $teachers = \App\Models\Employee::with(['advisedSections:id,name,adviser_id'])
    //         ->orderBy('last_name')->get();

    //     foreach ($teachers as $teacher) {
    //         $baseLoad = \App\Models\SectionSubject::where('employee_id', $teacher->id)->count();

    //         // Add debug log for the teacher
    //         \Log::info('Processing teacher', [
    //             'employee_id' => $teacher->id,
    //             'name' => $teacher->first_name . ' ' . $teacher->last_name,
    //             'base_teaching_load' => $baseLoad
    //         ]);

    //         if ($currentAcademicYearId) {
    //             $isAdviser = \App\Models\Section::where('adviser_id', $teacher->id)
    //                 ->whereHas('cluster', function ($q) use ($currentAcademicYearId) {
    //                     $q->where('academic_year_id', $currentAcademicYearId);
    //                 })
    //                 ->exists();

    //             // Log the result for each teacher
    //             \Log::info('Adviser check', [
    //                 'employee_id' => $teacher->id,
    //                 'is_adviser' => $isAdviser
    //             ]);

    //             // Find and log actual matching section(s)
    //             $advisedSections = \App\Models\Section::where('adviser_id', $teacher->id)
    //                 ->whereHas('cluster', function ($q) use ($currentAcademicYearId) {
    //                     $q->where('academic_year_id', $currentAcademicYearId);
    //                 })
    //                 ->get();
    //             \Log::info('Sections with this teacher as adviser in current academic year', [
    //                 'employee_id' => $teacher->id,
    //                 'sections' => $advisedSections->toArray()
    //             ]);
    //         } else {
    //             \Log::info('No current academic year set!');
    //             $isAdviser = false;
    //         }

    //         $teacher->is_adviser = $isAdviser;
    //         $teacher->adviser_load = $isAdviser ? 1 : 0;
    //         $teacher->teaching_load = $baseLoad + ($isAdviser ? 1 : 0);
    //         $teacher->max_load = 6;
    //     }

    //     $sectionSubjects = \App\Models\SectionSubject::with([
    //         'section',
    //         'assignedSubject.track',
    //         'assignedSubject.cluster',
    //         'assignedSubject.subject',
    //         'assignedSubject.academicYear'
    //     ])->get()->map(function ($s) {
    //         return [
    //             'id' => $s->id,
    //             'section' => $s->section ? $s->section->only(['id', 'name']) : null,
    //             'assigned_subject' => [
    //                 'id' => $s->assignedSubject->id,
    //                 'track_id' => $s->assignedSubject->track_id,
    //                 'cluster_id' => $s->assignedSubject->cluster_id,
    //                 'academic_year_id' => $s->assignedSubject->academic_year_id,
    //                 'subject' => $s->assignedSubject->subject ? [
    //                     'id' => $s->assignedSubject->subject->id,
    //                     'title' => $s->assignedSubject->subject->title ?? null,
    //                     'name' => $s->assignedSubject->subject->name ?? null,
    //                 ] : null,
    //                 'cluster' => $s->assignedSubject->cluster ? $s->assignedSubject->cluster->only(['id', 'name', 'track_id']) : null,
    //                 'track' => $s->assignedSubject->track ? $s->assignedSubject->track->only(['id', 'name']) : null,
    //             ],
    //             'grade_level' => $s->grade_level,
    //             'semester' => $s->semester,
    //             'employee_id' => $s->employee_id,
    //         ];
    //     });

    //     return [
    //         'teachers' => $teachers,
    //         'section_subjects' => $sectionSubjects,
    //     ];
    // }
}
