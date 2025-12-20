<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Section;
use App\Models\AcademicYear;
use App\Models\Cluster;

class SectionSeeder extends Seeder
{
    public function run()
    {
        $currentAcademicYear = AcademicYear::getCurrentAcademicYear();
        
        if (!$currentAcademicYear) {
            $this->command->error('No current academic year found. Please create one first.');
            return;
        }

        // Get first available cluster as default
        $defaultCluster = Cluster::first();
        if (!$defaultCluster) {
            $this->command->error('No clusters found. Please create clusters first.');
            return;
        }

        $sections = [
            // Grade 11 sections
            ['name' => 'Grade 11 - STEM A', 'grade_level' => 11],
            ['name' => 'Grade 11 - STEM B', 'grade_level' => 11],
            ['name' => 'Grade 11 - ABM A', 'grade_level' => 11],
            ['name' => 'Grade 11 - HUMSS A', 'grade_level' => 11],
            ['name' => 'Grade 11 - GAS A', 'grade_level' => 11],
            
            // Grade 12 sections
            ['name' => 'Grade 12 - STEM A', 'grade_level' => 12],
            ['name' => 'Grade 12 - STEM B', 'grade_level' => 12],
            ['name' => 'Grade 12 - ABM A', 'grade_level' => 12],
            ['name' => 'Grade 12 - HUMSS A', 'grade_level' => 12],
            ['name' => 'Grade 12 - GAS A', 'grade_level' => 12],
        ];

        foreach ($sections as $sectionData) {
            Section::updateOrCreate(
                [
                    'name' => $sectionData['name'],
                    'academic_year_id' => $currentAcademicYear->id,
                ],
                [
                    'grade_level' => $sectionData['grade_level'],
                    'cluster_id' => $defaultCluster->id,
                    'adviser_id' => null,
                ]
            );
        }

        $this->command->info('Sections seeded successfully!');
    }
}