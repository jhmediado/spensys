<?php

namespace App\Services;

use App\Models\CoreSubject;
use App\Models\Elective;
use App\Models\Student;
use App\Models\StudentSubjectAssignment;
use Illuminate\Support\Facades\Log;

class StudentSubjectAssignmentService
{
    /**
     * Assign core subjects and electives (+ field/immersion) for a student by grade.
     */
    public function assignSubjectsForYear(
        Student $student,
        $gradeLevel,
        $academicYear,
        $fieldExperienceHours = null,
        $fieldExperienceWeeks = 10,
        $immersionHours = null,
        $immersionWeeks = 8
    ) {
        $studentId = $student->id;
        $trackName = strtolower(optional($student->track)->name ?? '');
        $clusterId = $student->cluster_id;

        Log::info("START: Assign subjects", [
            'student_id' => $studentId,
            'grade_level' => $gradeLevel,
            'track' => $trackName,
            'academic_year' => $academicYear,
            'field_experience_hours' => $fieldExperienceHours,
            'immersion_hours' => $immersionHours,
        ]);

        // 1. Determine core subject assignment (G11 only)
        $coreSubjects = collect();
        if ($gradeLevel == 11) {
            $coreSubjects = CoreSubject::where('grade_level', $gradeLevel)->get();
        }
        Log::debug("Loaded core subjects", [
            'count' => $coreSubjects->count(),
            'subject_ids' => $coreSubjects->pluck('id')->all()
        ]);

        // 2. Get all candidate electives, filtered
        $electives = Elective::query()
            ->where('grade_level', $gradeLevel)
            ->where(function ($q) use ($student) {
                $q->where('track_id', $student->track_id)->orWhereNull('track_id');
            })
            ->where(function ($q) use ($clusterId) {
                $q->where('cluster_id', $clusterId)->orWhereNull('cluster_id');
            })
            ->get();

        Log::debug("Loaded electives before filtering", [
            'count' => $electives->count(),
            'elective_ids' => $electives->pluck('id')->all()
        ]);

        $alreadyPassedElectiveIds = StudentSubjectAssignment::query()
            ->where('student_id', $studentId)
            ->where('subjectable_type', Elective::class)
            ->where('status', 'passed')
            ->pluck('subjectable_id')
            ->toArray();

        Log::debug("Already passed electives", [
            'count' => count($alreadyPassedElectiveIds),
            'elective_ids' => $alreadyPassedElectiveIds
        ]);

        $eligibleElectives = $electives->filter(function ($elective) use ($alreadyPassedElectiveIds, $studentId) {
            $prereqs = $elective->prerequisites; // Returns a collection of Electives
            if ($prereqs->isNotEmpty()) {
                $passedPrereqCount = StudentSubjectAssignment::query()
                    ->where('student_id', $studentId)
                    ->where('subjectable_type', Elective::class)
                    ->whereIn('subjectable_id', $prereqs->pluck('id'))
                    ->where('status', 'passed')
                    // Uncomment below if you want to check grade/sem too
                    ->where('grade_level', '<', $elective->grade_level)
                    ->where(function ($q) use ($elective) {
                        $q->where('semester', '<', $elective->semester)
                          ->orWhereNull('semester');
                    })
                    ->count();
                if ($passedPrereqCount < $prereqs->count()) {
                    return false;
                }
            }
            return !in_array($elective->id, $alreadyPassedElectiveIds);
        })->values();

        Log::debug("Eligible electives after filtering", [
            'count' => $eligibleElectives->count(),
            'elective_ids' => $eligibleElectives->pluck('id')->all()
        ]);

        // 3. Compute assignment parameters
        $params = $this->getLoadParams($trackName, $gradeLevel);
        Log::info("Calculated load params", ['params' => $params, 'track' => $trackName, 'grade_level' => $gradeLevel]);

        $coreSubjectCount = ($gradeLevel == 11) ? 5 : 0;
        $maxElectives = $params['max_electives'];
        $electiveHours = $params['elective_hours'];
        $electiveWeeks = $params['elective_weeks'];
        $maxWeeklyHours = $params['max_weekly_hours'];

        $electivesToAssign = $eligibleElectives->take($maxElectives);
        Log::info("Electives to assign", [
            'assigned_count' => $electivesToAssign->count(),
            'elective_ids' => $electivesToAssign->pluck('id')->all()
        ]);

        // 4. Assignment (core)
        $assignedCore = [];
        foreach ($coreSubjects as $subject) {
            $assign = StudentSubjectAssignment::firstOrCreate([
                'student_id' => $studentId,
                'subjectable_type' => CoreSubject::class,
                'subjectable_id' => $subject->id,
                'grade_level' => $gradeLevel,
                'semester' => $subject->semester ?? null,
            ]);
            $assignedCore[] = $subject->id;
        }
        Log::info("Assigned core subjects", [
            'assigned_ids' => $assignedCore
        ]);

        // 5. Assignment (electives)
        $assignedElectives = [];
        foreach ($electivesToAssign as $elective) {
            $assign = StudentSubjectAssignment::firstOrCreate([
                'student_id' => $studentId,
                'subjectable_type' => Elective::class,
                'subjectable_id' => $elective->id,
                'grade_level' => $gradeLevel,
                'semester' => $elective->semester ?? null,
            ]);
            $assignedElectives[] = $elective->id;
        }
        Log::info("Assigned elective subjects", [
            'assigned_ids' => $assignedElectives
        ]);

        // 6. Compute weekly loads & overload rules
        $overloadDebug = [];
        // ==== Academic TRACK: ====
        if ($trackName === 'academic') {
            if ($gradeLevel == 11) {
                $coreSubjectHoursPerWeek = ($coreSubjectCount * 160) / 40;
                $electiveHoursPerWeek = ($assignedElectives ? count($assignedElectives) : 0) * (80 / 20);

                $totalWeeklyHours = $coreSubjectHoursPerWeek + $electiveHoursPerWeek;
                $overloadDebug = [
                    'core_subject_hour/wk' => $coreSubjectHoursPerWeek,
                    'elective_hour/wk' => $electiveHoursPerWeek,
                    'total_weekly_hours' => $totalWeeklyHours,
                    'max_allowed' => 30
                ];

                Log::debug("Academic G11 load calc", $overloadDebug);

                if ($totalWeeklyHours > 30) {
                    Log::error("Academic G11 overload detected", $overloadDebug);
                    throw new \Exception("Grade 11 Academic: Overload. Spread electives across semesters. Weekly total = {$totalWeeklyHours}, max allowed = 30.");
                }
            } else { // G12
                $coreSubjectHoursPerWeek = 0;
                $electiveHoursPerWeek = ($assignedElectives ? count($assignedElectives) : 0) * (80 / 20);

                $fieldExpHoursPerWeek = 0;
                if ($fieldExperienceHours && $fieldExperienceWeeks) {
                    $fieldExpHoursPerWeek = $fieldExperienceHours / $fieldExperienceWeeks;
                }

                $totalWeeklyHours = $electiveHoursPerWeek + $fieldExpHoursPerWeek;
                $overloadDebug = [
                    'core_subject_hour/wk' => $coreSubjectHoursPerWeek,
                    'elective_hour/wk' => $electiveHoursPerWeek,
                    'field_exp_hour/wk' => $fieldExpHoursPerWeek,
                    'total_weekly_hours' => $totalWeeklyHours,
                    'max_allowed' => 30
                ];
                Log::debug("Academic G12 load calc", $overloadDebug);

                if ($totalWeeklyHours > 30) {
                    Log::error("Academic G12 overload detected", $overloadDebug);
                    throw new \Exception("Grade 12 Academic: Overload. Adjust electives/Field Experience. Weekly: {$totalWeeklyHours}, max: 30.");
                }
            }
        }
        // ==== TechPro TRACK: ====
        elseif ($trackName === 'techpro') {
            if ($gradeLevel == 11) {
                $coreSubjectHoursPerWeek = ($coreSubjectCount * 160) / 40;
                $techProElectiveHoursPerWeek = (count($assignedElectives) * 320) / 40;
                $totalWeeklyHours = $coreSubjectHoursPerWeek + $techProElectiveHoursPerWeek;

                $overloadDebug = [
                    'core_subject_hour/wk' => $coreSubjectHoursPerWeek,
                    'elective_hour/wk' => $techProElectiveHoursPerWeek,
                    'total_weekly_hours' => $totalWeeklyHours,
                    'max_allowed' => 30
                ];
                Log::debug("TechPro G11 load calc", $overloadDebug);

                if ($totalWeeklyHours > 30) {
                    Log::error("TechPro G11 overload detected", $overloadDebug);
                    throw new \Exception("Grade 11 TechPro: Overload. Do not load more than 1 elective. Weekly: {$totalWeeklyHours}, max: 30.");
                }
            } else { // TechPro G12
                $coreSubjectHoursPerWeek = 0;
                $techProElectiveHoursPerWeek = (count($assignedElectives) * 320) / 20;

                $immersionHoursPerWeek = 0;
                if ($immersionHours && $immersionWeeks) {
                    $immersionHoursPerWeek = $immersionHours / $immersionWeeks;
                }
                $totalWeeklyHours = $techProElectiveHoursPerWeek + $immersionHoursPerWeek;

                $overloadDebug = [
                    'core_subject_hour/wk' => $coreSubjectHoursPerWeek,
                    'elective_hour/wk' => $techProElectiveHoursPerWeek,
                    'immersion_hour/wk' => $immersionHoursPerWeek,
                    'total_weekly_hours' => $totalWeeklyHours,
                    'max_allowed' => 30
                ];
                Log::debug("TechPro G12 load calc", $overloadDebug);

                // Full-time immersion rule
                if ($immersionHoursPerWeek >= 40) {
                    if ($techProElectiveHoursPerWeek > 0) {
                        Log::error("TechPro G12 overload with fulltime immersion", $overloadDebug);
                        throw new \Exception("Grade 12 TechPro: Full-time immersion (>=40hrs/wk); do not load any other subjects.");
                    }
                    // All time is immersion, it's allowed
                    $totalWeeklyHours = $immersionHoursPerWeek;
                } elseif ($totalWeeklyHours > 30) {
                    Log::error("TechPro G12 overload detected", $overloadDebug);
                    throw new \Exception("Grade 12 TechPro: Overload. Adjust elective or immersion schedule. Weekly: {$totalWeeklyHours}, max: 30.");
                }
            }
        } else {
            Log::error("Unknown track: cannot calculate load", [
                'student_id' => $studentId,
                'track' => $trackName
            ]);
            throw new \Exception("Unknown track: cannot calculate subject load for track={$trackName}");
        }

        // Final Log
        Log::info("FINISHED: Subject assignment for student", [
            'student_id' => $studentId,
            'core_subjects_assigned' => $assignedCore,
            'electives_assigned' => $assignedElectives,
            'total_weekly_hours' => round($totalWeeklyHours, 2),
            'field_experience_hours_per_week' => $fieldExpHoursPerWeek ?? null,
            'immersion_hours_per_week' => $immersionHoursPerWeek ?? null
        ]);

        return [
            'core_subjects_assigned' => collect($assignedCore),
            'electives_assigned' => collect($assignedElectives),
            'total_weekly_hours' => round($totalWeeklyHours, 2),
            'field_experience_hours_per_week' => $fieldExpHoursPerWeek ?? null,
            'immersion_hours_per_week' => $immersionHoursPerWeek ?? null
        ];
    }

    protected function getLoadParams($trackName, $gradeLevel)
    {
        Log::debug("getLoadParams called", ['track' => $trackName, 'grade_level' => $gradeLevel]);
        if ($trackName === 'techpro') {
            if ($gradeLevel == 11) {
                return [
                    'max_electives' => 1,
                    'elective_hours' => 320,
                    'elective_weeks' => 40,
                    'max_weekly_hours' => 30
                ];
            } else {
                return [
                    'max_electives' => 1,
                    'elective_hours' => 320,
                    'elective_weeks' => 20,
                    'max_weekly_hours' => 30
                ];
            }
        } else {
            if ($gradeLevel == 11) {
                return [
                    'max_electives' => 5,
                    'elective_hours' => 80,
                    'elective_weeks' => 20,
                    'max_weekly_hours' => 30
                ];
            } else {
                return [
                    'max_electives' => 5,
                    'elective_hours' => 80,
                    'elective_weeks' => 20,
                    'max_weekly_hours' => 30
                ];
            }
        }
    }
}
