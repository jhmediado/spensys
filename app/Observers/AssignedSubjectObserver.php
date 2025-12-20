<?php

namespace App\Observers;

use App\Models\AssignedSubject;
use App\Models\Section;
use App\Models\SectionSubject;

class AssignedSubjectObserver
{
    public function created(AssignedSubject $assignedSubject)
    {
        $this->createSectionSubject($assignedSubject);
    }

    private function createSectionSubject(AssignedSubject $assignedSubject)
    {
        if (!$assignedSubject->cluster_id) return;

        // Find or create section for this cluster and grade
        $section = Section::firstOrCreate([
            'cluster_id' => $assignedSubject->cluster_id,
            'grade_level' => $assignedSubject->grade_level,
            'academic_year_id' => $assignedSubject->academic_year_id,
        ], [
            'name' => $assignedSubject->cluster->name . ' - Grade ' . $assignedSubject->grade_level,
        ]);

        // Create section subject
        SectionSubject::firstOrCreate([
            'section_id' => $section->id,
            'assigned_subject_id' => $assignedSubject->id,
        ], [
            'grade_level' => $assignedSubject->grade_level,
            'semester' => $assignedSubject->semester,
            'academic_year_id' => $assignedSubject->academic_year_id,
        ]);
    }
}