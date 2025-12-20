<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\SectionSubject;
use App\Models\AssignedSubject;
use App\Models\AcademicYear;
use App\Models\Cluster;

class TestSectionSubjectsSeeder extends Seeder
{
    public function run()
    {
        $currentYear = AcademicYear::getCurrentAcademicYear();
        if (!$currentYear) {
            $this->command->error('No current academic year found');
            return;
        }

        $clusters = Cluster::where('academic_year_id', $currentYear->id)->get();
        
        foreach ($clusters as $cluster) {
            // Create sections for each cluster
            $section11 = Section::firstOrCreate([
                'name' => $cluster->name . ' - Grade 11',
                'cluster_id' => $cluster->id,
                'grade_level' => '11',
                'academic_year_id' => $currentYear->id,
            ]);

            $section12 = Section::firstOrCreate([
                'name' => $cluster->name . ' - Grade 12', 
                'cluster_id' => $cluster->id,
                'grade_level' => '12',
                'academic_year_id' => $currentYear->id,
            ]);

            // Get assigned subjects for this cluster
            $assignedSubjects = AssignedSubject::where('cluster_id', $cluster->id)
                ->where('academic_year_id', $currentYear->id)
                ->get();

            foreach ($assignedSubjects as $assignedSubject) {
                $section = ($assignedSubject->grade_level == '11') ? $section11 : $section12;
                
                SectionSubject::firstOrCreate([
                    'section_id' => $section->id,
                    'assigned_subject_id' => $assignedSubject->id,
                    'grade_level' => $assignedSubject->grade_level,
                    'semester' => $assignedSubject->semester,
                    'academic_year_id' => $currentYear->id,
                ]);
            }
        }

        $this->command->info('Test sections and section subjects created successfully!');
    }
}