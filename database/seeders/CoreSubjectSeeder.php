<?php

namespace Database\Seeders;

use App\Models\CoreSubject;
use Illuminate\Database\Seeder;

class CoreSubjectSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = [

            // -----------------------------
            // 🎓 GRADE 11 CORE SUBJECTS
            // -----------------------------
            ['code' => 'CS_ORALCOM',   'title' => 'Oral Communication'],
            ['code' => 'CS_KPWKP',     'title' => 'Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino'],
            ['code' => 'CS_21STLIT',   'title' => '21st Century Literature from the Philippines and the World'],
            ['code' => 'CS_GENMATH',   'title' => 'General Mathematics'],
            ['code' => 'CS_EARTHLIFE', 'title' => 'Earth and Life Science'],
            ['code' => 'CS_PERDEV',    'title' => 'Personal Development'],
            ['code' => 'CS_READWRITE', 'title' => 'Reading and Writing'],
            ['code' => 'CS_PAGBASA',   'title' => 'Pagbasa at Pagsusuri ng Iba’t Ibang Teksto Tungo sa Pananaliksik'],
            ['code' => 'CS_STATPROB',  'title' => 'Statistics and Probability'],
            ['code' => 'CS_PHYSCI',    'title' => 'Physical Science'],
            ['code' => 'CS_PEH1',      'title' => 'Physical Education and Health 1'],
            ['code' => 'CS_PEH2',      'title' => 'Physical Education and Health 2'],
            ['code' => 'CS_CPAr',      'title' => 'Contemporary Philippine Arts from the Regions'],
            ['code' => 'CS_UCSP',      'title' => 'Understanding Culture, Society, and Politics'],
            ['code' => 'CS_IPHP',      'title' => 'Introduction to the Philosophy of the Human Person'],
            ['code' => 'CS_PEH3',      'title' => 'Physical Education and Health 3'],
            ['code' => 'CS_PEH4',      'title' => 'Physical Education and Health 4'],
        ];

        foreach ($subjects as $subject) {
            CoreSubject::firstOrCreate(
                ['code' => $subject['code']],
                [
                    'title'       => $subject['title'],
                    'is_active'   => true,
                ]
            );
        }

        $this->command->info('✅ Core subjects seeded successfully.');
    }
}
