<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use App\Models\Cluster;
use Illuminate\Database\Seeder;

class ClusterSeeder extends Seeder
{
    public function run(): void
    {
        $currentYear = AcademicYear::getCurrentAcademicYear();

        if (!$currentYear) {
            $this->command->warn('⚠️ No active academic year found. ClusterSeeder skipped.');
            return;
        }

        /**
         * IMPORTANT:
         * - Seeder runs ONLY if there are no clusters yet
         * - Allows you to manage clusters manually via UI
         */
        if (Cluster::where('academic_year_id', $currentYear->id)->exists()) {
            $this->command->info('ℹ️ Clusters already exist for this academic year. Seeder skipped.');
            return;
        }

        $clusters = [
            // 🎓 Academic Track (track_id = 1)
            ['name' => 'STEM (Science, Technology, Engineering, Mathematics)', 'track_id' => 1],
            ['name' => 'Business & Entrepreneurship', 'track_id' => 1],
            ['name' => 'Arts, Social Sciences, and Humanities', 'track_id' => 1],
            ['name' => 'Sports, Health, and Wellness', 'track_id' => 1],

            // 🛠️ TechPro Track (track_id = 2)
            ['name' => 'ICT Support and Programming', 'track_id' => 2],
            ['name' => 'Hospitality and Tourism', 'track_id' => 2],
            ['name' => 'Agri-Fishery Business and Food Innovation', 'track_id' => 2],
            ['name' => 'Industrial and Construction Technologies', 'track_id' => 2],
            ['name' => 'Creative Arts and Design Technologies', 'track_id' => 2],
            ['name' => 'Automotive and Small Engine Technologies', 'track_id' => 2],
        ];

        foreach ($clusters as $data) {
            $cluster = Cluster::create([
                'name' => $data['name'],
                'track_id' => $data['track_id'],
                'academic_year_id' => $currentYear->id,
                'is_active' => true,
            ]);

            // ✅ EXACT behavior of ClusterController@store
            $cluster->gradeLevels()->createMany([
                ['grade_level' => 11],
                ['grade_level' => 12],
            ]);
        }

        $this->command->info('✅ Default clusters seeded successfully.');
    }
}
