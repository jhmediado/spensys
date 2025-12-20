<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AssignedSubject;
use App\Models\AcademicYear;
use App\Models\Track;
use App\Models\Cluster;
use App\Models\CoreSubject;
use App\Models\Elective;

class TestAssignedSubjectsSeeder extends Seeder
{
    public function run()
    {
        $currentYear = AcademicYear::getCurrentAcademicYear();
        if (!$currentYear) {
            $this->command->error('No current academic year found');
            return;
        }

        $track = Track::first();
        if (!$track) {
            $this->command->error('No tracks found');
            return;
        }

        $clusters = Cluster::where('academic_year_id', $currentYear->id)->get();

        if ($clusters->isEmpty()) {
            $this->command->error('No clusters found for current academic year');
            return;
        }

        $coreSubjects = CoreSubject::limit(5)->get();
        $electives = Elective::limit(10)->get();

        foreach ($clusters as $cluster) {
            $clusterTrack = $cluster->track_id ?: $track->id;
            // Assign core subjects to Grade 11
            foreach ($coreSubjects as $core) {
                AssignedSubject::firstOrCreate([
                    'track_id' => $clusterTrack,
                    'cluster_id' => $cluster->id,
                    'academic_year_id' => $currentYear->id,
                    'grade_level' => '11',
                    'semester' => '1',
                    'subject_id' => $core->id,
                    'subject_type' => CoreSubject::class,
                ]);
            }

            // Assign electives to both grades
            foreach ($electives as $index => $elective) {
                $grade = ($index % 2 == 0) ? '11' : '12';
                $semester = ($index % 4 < 2) ? '1' : '2';
                
                AssignedSubject::firstOrCreate([
                    'track_id' => $clusterTrack,
                    'cluster_id' => $cluster->id,
                    'academic_year_id' => $currentYear->id,
                    'grade_level' => $grade,
                    'semester' => $semester,
                    'subject_id' => $elective->id,
                    'subject_type' => Elective::class,
                ]);
            }
        }

        $this->command->info('Test assigned subjects created successfully!');
    }
}