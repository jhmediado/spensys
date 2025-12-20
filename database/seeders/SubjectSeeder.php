<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            // Core Subjects
            ['name' => 'Oral Communication', 'code' => 'OCOM', 'description' => 'Core subject.'],
            ['name' => 'Reading and Writing', 'code' => 'RW', 'description' => 'Core subject.'],
            ['name' => 'Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino', 'code' => 'KPWKP', 'description' => 'Core subject.'],
            ['name' => '21st Century Literature from the Philippines and the World', 'code' => '21CLPW', 'description' => 'Core subject.'],
            ['name' => 'Contemporary Philippine Arts from the Regions', 'code' => 'CPAR', 'description' => 'Core subject.'],
            ['name' => 'Media and Information Literacy', 'code' => 'MIL', 'description' => 'Core subject.'],
            ['name' => 'General Mathematics', 'code' => 'GenMath', 'description' => 'Core subject.'],
            ['name' => 'Statistics and Probability', 'code' => 'StatProb', 'description' => 'Core subject.'],
            ['name' => 'Earth and Life Science', 'code' => 'ELS', 'description' => 'Core subject.'],
            ['name' => 'Physical Science', 'code' => 'PhySci', 'description' => 'Core subject.'],
            ['name' => 'Introduction to the Philosophy of the Human Person', 'code' => 'IPhilo', 'description' => 'Core subject.'],
            ['name' => 'Physical Education and Health', 'code' => 'PEH', 'description' => 'Core subject.'],
            ['name' => 'Personal Development', 'code' => 'PD', 'description' => 'Core subject.'],
            ['name' => 'Understanding Culture, Society and Politics', 'code' => 'UCSP', 'description' => 'Core subject.'],
            ['name' => 'Disaster Readiness and Risk Reduction', 'code' => 'DRRR', 'description' => 'Core (STEM/ABM).'],

            // Applied Subjects
            ['name' => 'Filipino sa Piling Larang', 'code' => 'FPL', 'description' => 'Applied subject.'],
            ['name' => 'Practical Research 1', 'code' => 'PR1', 'description' => 'Applied subject.'],
            ['name' => 'Practical Research 2', 'code' => 'PR2', 'description' => 'Applied subject.'],
            ['name' => 'Empowerment Technologies', 'code' => 'ETech', 'description' => 'Applied subject.'],
            ['name' => 'Inquiries, Investigations and Immersion', 'code' => 'III', 'description' => 'Applied subject.'],
            ['name' => 'Entrepreneurship', 'code' => 'Entre', 'description' => 'Applied subject.'],
            ['name' => 'Pagsulat sa Filipino sa Piling Larang', 'code' => 'PFPL', 'description' => 'Applied subject.'],

            // Specialized Subjects (Sample STEM, ABM, HUMSS, TVL)
            ['name' => 'Pre-Calculus', 'code' => 'PreCalc', 'description' => 'Specialized (STEM).'],
            ['name' => 'Basic Calculus', 'code' => 'BasicCalc', 'description' => 'Specialized (STEM).'],
            ['name' => 'General Biology 1', 'code' => 'Bio1', 'description' => 'Specialized (STEM).'],
            ['name' => 'General Biology 2', 'code' => 'Bio2', 'description' => 'Specialized (STEM).'],
            ['name' => 'General Chemistry 1', 'code' => 'Chem1', 'description' => 'Specialized (STEM).'],
            ['name' => 'General Chemistry 2', 'code' => 'Chem2', 'description' => 'Specialized (STEM).'],
            ['name' => 'General Physics 1', 'code' => 'Phys1', 'description' => 'Specialized (STEM).'],
            ['name' => 'General Physics 2', 'code' => 'Phys2', 'description' => 'Specialized (STEM).'],

            ['name' => 'Applied Economics', 'code' => 'AEconomic', 'description' => 'Specialized (ABM).'],
            ['name' => 'Business Ethics and Social Responsibility', 'code' => 'BESR', 'description' => 'Specialized (ABM).'],
            ['name' => 'Fundamentals of Accountancy, Business and Management 1', 'code' => 'FABM1', 'description' => 'Specialized (ABM).'],
            ['name' => 'Fundamentals of Accountancy, Business and Management 2', 'code' => 'FABM2', 'description' => 'Specialized (ABM).'],
            ['name' => 'Business Math', 'code' => 'BMath', 'description' => 'Specialized (ABM).'],
            ['name' => 'Business Finance', 'code' => 'BFinance', 'description' => 'Specialized (ABM).'],
            ['name' => 'Organization and Management', 'code' => 'OrgMgmt', 'description' => 'Specialized (ABM).'],
            ['name' => 'Principles of Marketing', 'code' => 'PMarketing', 'description' => 'Specialized (ABM).'],

            ['name' => 'Creative Writing', 'code' => 'CWriting', 'description' => 'Specialized (HUMSS).'],
            ['name' => 'Introduction to World Religions and Belief Systems', 'code' => 'WRBS', 'description' => 'Specialized (HUMSS).'],
            ['name' => 'Philippine Politics and Governance', 'code' => 'PPG', 'description' => 'Specialized (HUMSS).'],
            ['name' => 'Community Engagement, Solidarity and Citizenship', 'code' => 'CESC', 'description' => 'Specialized (HUMSS).'],
            ['name' => 'Disciplines and Ideas in the Social Sciences', 'code' => 'DISS', 'description' => 'Specialized (HUMSS).'],
            ['name' => 'Disciplines and Ideas in the Applied Social Sciences', 'code' => 'DIASS', 'description' => 'Specialized (HUMSS).'],

            ['name' => 'Cookery', 'code' => 'Cook', 'description' => 'Specialized (TVL).'],
            ['name' => 'Bread and Pastry Production', 'code' => 'BPP', 'description' => 'Specialized (TVL).'],
            ['name' => 'Food and Beverage Services', 'code' => 'FBS', 'description' => 'Specialized (TVL).'],
            ['name' => 'Housekeeping', 'code' => 'HK', 'description' => 'Specialized (TVL).'],
        ];

        foreach ($subjects as $subject) {
            Subject::firstOrCreate(
                ['code' => $subject['code']],
                ['name' => $subject['name'], 'description' => $subject['description']]
            );
        }
    }
}
