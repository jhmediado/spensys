<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Track;
use App\Models\Cluster;
use App\Models\AcademicYear;
use App\Models\CoreSubject;
use App\Models\Elective;

class AssignSubjectToClustersSeeder extends Seeder
{
    public function run(): void
    {
        $academicYear = AcademicYear::orderBy('id')->first();
        if (!$academicYear) {
            $this->command->warn('No Academic Years found.');
            return;
        }

        // Academic Track (assign core to all of its clusters, for grade 11)
        $academicTrack = Track::where('name', 'Academic Track')->first();
        if ($academicTrack) {
            $clusterIds = Cluster::pluck('id')->all(); // or filter to only Academic clusters if needed

            $coreSubjects = CoreSubject::all()->values();

            foreach ($clusterIds as $cluster_id) {
                foreach ($coreSubjects as $index => $core) {
                    $semester = ($index < 2) ? '1' : '2';
                    DB::table('assigned_subjects')->insert([
                        'track_id'         => $academicTrack->id,
                        'cluster_id'       => $cluster_id,
                        'subject_id'       => $core->id,
                        'subject_type'     => CoreSubject::class,
                        'academic_year_id' => $academicYear->id,
                        'semester'         => $semester,
                        'grade_level'      => 11,
                        'created_at'       => now(),
                        'updated_at'       => now(),
                    ]);
                }
            }
        } else {
            $this->command->warn('Academic Track not found.');
        }

        // Electives as normal: assigned to where their cluster/track/level is set
        $electives = Elective::all();
        foreach ($electives as $elective) {
            DB::table('assigned_subjects')->insert([
                'track_id'         => $elective->track_id,
                'cluster_id'       => $elective->cluster_id,
                'subject_id'       => $elective->id,
                'subject_type'     => Elective::class,
                'academic_year_id' => $academicYear->id,
                'semester'         => $elective->semester ?? '1',
                'grade_level'      => $elective->grade_level,
                'created_at'       => now(),
                'updated_at'       => now(),
            ]);
        }
    }
}