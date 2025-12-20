<?php

namespace App\Services;

use App\Models\AssignedSubject;
use App\Models\Cluster;
use App\Models\Section;
use App\Models\SectionSubject;
use App\Models\Setting;
use App\Models\StudentEnrollment;
use App\Models\StudentSectionAssignment;
use App\Models\StudentSubjectAssignment;
use App\Models\TeacherSubjects;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SectioningService
{
    private int $maxPerSection = 40;

    public function cleanupAllSemesters($academicYear, int $gradeLevel): void
    {
        $oldSectionIds = Section::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->pluck('id');

        if ($oldSectionIds->isEmpty()) {
            Log::info('ℹ️ [Cleanup] No sections found to remove.', [
                'academic_year_id' => $academicYear->id,
                'grade_level'      => $gradeLevel,
            ]);
            return;
        }

        Log::info('🧨 [Cleanup] Removing section‑related data (all semesters).', [
            'academic_year_id' => $academicYear->id,
            'grade_level'      => $gradeLevel,
            'section_count'    => $oldSectionIds->count(),
        ]);

        StudentSubjectAssignment::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->delete();

        SectionSubject::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->delete();

        StudentSectionAssignment::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->whereIn('section_id', $oldSectionIds)
            ->delete();

        Section::withoutGlobalScope('academic_year')
            ->whereIn('id', $oldSectionIds)
            ->delete();

        Log::info('✅ [Cleanup] Finished — all section data removed.', [
            'academic_year_id' => $academicYear->id,
            'grade_level'      => $gradeLevel,
            'deleted_sections' => $oldSectionIds->count(),
        ]);
    }

    /**
     * Auto‑section eligible students
     * - Clears old section data (sections, section-subjects, assignments)
     * - Applies current settings (room count, naming pattern)
     * - Sections students by cluster and gender (Sem 1)
     * - Reuses Sem 1 sections for Sem 2
     */
    public function autoSection($academicYear, int $semester, int $gradeLevel = 11): void
    {
        Log::info('▶ [SERVICE] START autoSection()', [
            'academic_year_id' => $academicYear->id,
            'grade_level'      => $gradeLevel,
            'semester'         => $semester,
        ]);

        DB::transaction(function () use ($academicYear, $semester, $gradeLevel) {

            // 1️⃣ SETTINGS
            $settings = Setting::first();
            $roomCount = (int) ($settings->room_count ?? 0);
            $sectionPattern = $settings->section_naming_template ?? 'Grade {grade} - Cluster {cluster} - Sec {number}';

            // 2️⃣ FETCH ELIGIBLE STUDENTS - STRICT GRADE FILTERING
            $eligible = StudentEnrollment::query()
                ->join('students', 'students.id', '=', 'student_enrollments.student_id')
                ->where('student_enrollments.academic_year_id', $academicYear->id)
                ->where('student_enrollments.grade_level', $gradeLevel)
                ->where('students.current_grade_level', $gradeLevel) // Double check grade level
                ->where('students.is_passed', 1)
                ->where('student_enrollments.is_enrolled', 1)
                ->where(function($q) {
                    $q->where('students.is_graduated', 0)->orWhereNull('students.is_graduated');
                })
                ->whereNotNull('student_enrollments.cluster_id')
                ->select(
                    'student_enrollments.*',
                    'students.sex',
                    'students.is_passed',
                    'students.current_grade_level'
                )
                ->get();

            if ($eligible->isEmpty()) {
                Log::warning("⚠ No eligible students found for Grade {$gradeLevel} (is_passed=1)", [
                    'academic_year_id' => $academicYear->id,
                ]);
                return;
            }

            $total = $eligible->count();
            Log::info('🎯 Eligible Enrollments Found', ['count' => $total]);

            // 3️⃣ CALCULATE CAPACITY
            if ($roomCount > 0) {
                $this->maxPerSection = (int) ceil(max(1, $total / $roomCount));
            }

            Log::info('📏 Capacity calculated', [
                'room_count'      => $roomCount,
                'max_per_section' => $this->maxPerSection,
            ]);

            // 4️⃣ GROUP BY CLUSTER
            $grouped = $eligible->groupBy('cluster_id');

            // ==============================================================
            // ✅ MAIN LOOP — now clean & isolated per cluster
            // ==============================================================
            foreach ($grouped as $clusterId => $records) {
                $cluster = Cluster::withoutGlobalScope('academic_year')->find($clusterId);
                if (! $cluster) {
                    Log::warning("⚠ Cluster {$clusterId} not found; skipping");
                    continue;
                }

                // 🧩 NEW: If Semester 2, clone section assignments from Semester 1
                if ($semester === 2) {
                    $previousAssignments = StudentSectionAssignment::withoutGlobalScope('academic_year')
                        ->where('academic_year_id', $academicYear->id)
                        ->where('semester', 1)
                        ->whereIn('student_id', $records->pluck('student_id'))
                        ->get(['student_id', 'section_id'])
                        ->keyBy('student_id');

                    if ($previousAssignments->isNotEmpty()) {
                        $sem2Assignments = [];
                        foreach ($previousAssignments as $studentId => $a) {
                            $sem2Assignments[] = [
                                'student_id'        => $studentId,
                                'academic_year_id'  => $academicYear->id,
                                'section_id'        => $a->section_id,
                                'semester'          => 2,
                                'created_at'        => now(),
                                'updated_at'        => now(),
                            ];
                        }

                        StudentSectionAssignment::withoutGlobalScope('academic_year')->upsert(
                            $sem2Assignments,
                            ['student_id', 'academic_year_id', 'semester'],
                            ['section_id', 'updated_at']
                        );

                        Log::info("🔁 Reused Sem 1 section assignments for Cluster {$clusterId}", [
                            'students'       => count($sem2Assignments),
                            'sections_used'  => collect($sem2Assignments)->pluck('section_id')->unique()->values(),
                        ]);
                    }
                }

                $sectionSubjectRows = [];
                $count              = $records->count();
                $needed             = (int) ceil($count / $this->maxPerSection);

                Log::info("📦 Processing Cluster {$clusterId}", [
                    'students'         => $count,
                    'sections_needed'  => $needed,
                ]);

                // 5️⃣ CREATE OR REUSE SECTIONS (stable matching)
                $existingSections = Section::withoutGlobalScope('academic_year')
                    ->where('academic_year_id', $academicYear->id)
                    ->where('grade_level', $gradeLevel)
                    ->where('cluster_id', $clusterId)
                    ->orderBy('id')
                    ->get();

                // Count how many sections we need
                $needed = (int) ceil($count / $this->maxPerSection);
                $toCreate = max(0, $needed - $existingSections->count());

                if ($toCreate > 0) {
                    for ($i = 1; $i <= $toCreate; $i++) {
                        $newName = strtr($sectionPattern, [
                            '{cluster}' => $clusterId,
                            '{number}'  => $existingSections->count() + $i,
                            '{year}'    => $academicYear->year_label ?? $academicYear->id,
                            '{grade}'   => $gradeLevel,
                        ]);

                        Section::withoutGlobalScope('academic_year')->create([
                            'name'             => $newName,
                            'cluster_id'       => $clusterId,
                            'grade_level'      => $gradeLevel,
                            'academic_year_id' => $academicYear->id,
                            'created_at'       => now(),
                            'updated_at'       => now(),
                        ]);

                        Log::info("🧱 Created new section for cluster {$clusterId}", ['name' => $newName]);
                    }
                }

                // ✅ Re-fetch the full, up-to-date section list
                $sections = Section::withoutGlobalScope('academic_year')
                    ->where('academic_year_id', $academicYear->id)
                    ->where('grade_level', $gradeLevel)
                    ->where('cluster_id', $clusterId)
                    ->orderBy('id')
                    ->get();

                // 6️⃣ DISTRIBUTE STUDENTS BY GENDER (only for Sem 1)
                if ($semester === 1) {
                    $males   = $records->where('sex', 'Male')->shuffle()->values();
                    $females = $records->where('sex', 'Female')->shuffle()->values();
                    $sectionCount = max(1, $sections->count());
                    $assignments  = [];

                    foreach ($males as $i => $enr) {
                        $assignments[] = [
                            'student_id'        => $enr->student_id,
                            'academic_year_id'  => $academicYear->id,
                            'section_id'        => $sections[$i % $sectionCount]->id,
                            'semester'          => $semester,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];
                    }

                    foreach ($females as $i => $enr) {
                        $assignments[] = [
                            'student_id'        => $enr->student_id,
                            'academic_year_id'  => $academicYear->id,
                            'section_id'        => $sections[$i % $sectionCount]->id,
                            'semester'          => $semester,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];
                    }

                    StudentSectionAssignment::withoutGlobalScope('academic_year')
                        ->upsert($assignments, ['student_id', 'academic_year_id', 'semester'], ['section_id', 'updated_at']);

                    Log::info("👥 Student → Section Assignment Summary", [
                        'cluster_id'         => $clusterId,
                        'total_assignments'  => count($assignments),
                        'sections_used'      => $sections->pluck('id')->values(),
                        'sample'             => collect($assignments)->take(5),
                    ]);
                }

                // 7️⃣ SUBJECTS & TEACHERS
                $trackIds = $records->pluck('track_id')->unique()->filter()->all();
                $subjects = AssignedSubject::withoutGlobalScope('academic_year')
                    ->whereIn('track_id', $trackIds)
                    ->where(fn($q) => $q->whereNull('cluster_id')->orWhere('cluster_id', $clusterId))
                    ->where('academic_year_id', $academicYear->id)
                    ->where('semester', $semester)
                    ->where('grade_level', $gradeLevel)
                    ->get();

                Log::debug("📚 Subjects to Assign", [
                    'cluster_id'   => $clusterId,
                    'subject_count'=> $subjects->count(),
                    'subject_ids'  => $subjects->pluck('id')->take(10),
                ]);

                $teacherMap = TeacherSubjects::withoutGlobalScope('academic_year')
                    ->whereIn('assigned_subject_id', $subjects->pluck('id'))
                    ->get()
                    ->groupBy('assigned_subject_id');

                foreach ($subjects as $sub) {
                    $teachers = $teacherMap->get($sub->id, collect());
                    foreach ($sections as $section) {
                        $teacherId = $teachers->first()?->employee_id;
                        $sectionSubjectRows[] = [
                            'section_id'         => $section->id,
                            'assigned_subject_id'=> $sub->id,
                            'employee_id'        => $teacherId,
                            'academic_year_id'   => $academicYear->id,
                            'semester'           => $semester,
                            'grade_level'        => $gradeLevel,
                            'created_at'         => now(),
                            'updated_at'         => now(),
                        ];

                        Log::debug("🔗 Linking Section to Subject", [
                            'cluster_id'      => $clusterId,
                            'section_id'      => $section->id,
                            'assigned_subject_id'=> $sub->id,
                            'teacher_id'      => $teacherId,
                        ]);
                    }
                }

                $sectionSubjectRows = collect($sectionSubjectRows)
                    ->unique(fn($r) => "{$r['section_id']}-{$r['assigned_subject_id']}-{$r['academic_year_id']}-{$r['semester']}")
                    ->values()
                    ->all();

                // 8️⃣ STUDENT → SUBJECT ASSIGNMENT
                $secAssignments = StudentSectionAssignment::withoutGlobalScope('academic_year')
                    ->where('academic_year_id', $academicYear->id)
                    ->where('semester', $semester)
                    ->whereIn('student_id', $records->pluck('student_id'))
                    ->get()
                    ->keyBy('student_id');

                $stuSubRows = [];
                foreach ($secAssignments as $sid => $a) {
                    $list = collect($sectionSubjectRows)->where('section_id', $a->section_id);
                    foreach ($list as $sub) {
                        $stuSubRows[] = [
                            'student_id'        => $sid,
                            'assigned_subject_id'=> $sub['assigned_subject_id'],
                            'academic_year_id'  => $academicYear->id,
                            'semester'          => $semester,
                            'employee_id'       => $sub['employee_id'],
                            'grade_level'       => $gradeLevel,
                            'created_at'        => now(),
                            'updated_at'        => now(),
                        ];
                    }
                }

                Log::info("📖 Student → Subject Assignment Summary", [
                    'cluster_id'          => $clusterId,
                    'student_count'       => $secAssignments->count(),
                    'total_subject_links' => count($stuSubRows),
                    'sample'              => collect($stuSubRows)->take(5),
                ]);

                StudentSubjectAssignment::withoutGlobalScope('academic_year')->upsert(
                    $stuSubRows,
                    ['student_id', 'assigned_subject_id', 'academic_year_id', 'semester'],
                    ['employee_id', 'grade_level', 'updated_at']
                );

                // 9️⃣ UPDATE ENROLLMENT STATUS
                $studentIds = $records->pluck('student_id');
                StudentEnrollment::where('academic_year_id', $academicYear->id)
                    ->whereIn('student_id', $studentIds)
                    ->update(['is_enrolled' => 1]);

                Log::info("✅ Cluster {$clusterId} completed", [
                    'students'            => $records->count(),
                    'sections'            => $sections->count(),
                    'enrollments_updated' => $studentIds->count(),
                ]);

                // 🔟 UPSERT SectionSubject records
                SectionSubject::withoutGlobalScope('academic_year')->upsert(
                    $sectionSubjectRows,
                    ['section_id', 'assigned_subject_id', 'academic_year_id', 'semester'],
                    ['employee_id', 'grade_level', 'updated_at']
                );

                Log::info('📘 SectionSubject sync complete for cluster', [
                    'cluster_id' => $clusterId,
                    'records'    => count($sectionSubjectRows),
                ]);
            }
        });

        Log::info('▶ [SERVICE] END autoSection()', [
            'academic_year_id' => $academicYear->id,
            'grade_level'      => $gradeLevel,
            'semester'         => $semester,
        ]);
    }

    public function cleanupUnenrolledStudents($academicYear, int $gradeLevel): void
    {
        Log::info("🧹 [SERVICE] Cleaning unenrolled students — Grade {$gradeLevel}", [
            'academic_year_id' => $academicYear->id,
        ]);

        $unenrolledIds = StudentEnrollment::query()
            ->where('academic_year_id', $academicYear->id)
            ->where('grade_level', $gradeLevel)
            ->where('is_enrolled', 0)
            ->pluck('student_id')
            ->toArray();

        if (empty($unenrolledIds)) {
            Log::info("ℹ️ No unenrolled students found for Grade {$gradeLevel}");
            return;
        }

        $deletedSections = \App\Models\StudentSectionAssignment::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->whereIn('student_id', $unenrolledIds)
            ->delete();

        $deletedSubjects = \App\Models\StudentSubjectAssignment::withoutGlobalScope('academic_year')
            ->where('academic_year_id', $academicYear->id)
            ->whereIn('student_id', $unenrolledIds)
            ->delete();

        Log::info("✅ [SERVICE] Removed unenrolled students from assignments", [
            'grade_level' => $gradeLevel,
            'unenrolled_count' => count($unenrolledIds),
            'section_records_deleted' => $deletedSections,
            'subject_records_deleted' => $deletedSubjects,
        ]);
    }

}
