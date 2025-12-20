<?php

namespace Database\Seeders;

use App\Models\AcademicYear;
use Illuminate\Database\Seeder;
use App\Models\Track;
use App\Models\Cluster;
use Illuminate\Support\Facades\DB;
use App\Models\Elective;

class ElectiveSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $academicYearId = AcademicYear::orderByDesc('id')->first()?->id
            ?? AcademicYear::first()?->id; // fallback
        // Track IDs
        $academicId = Track::where('name', 'Academic Track')->first()->id;
        $techproId = Track::where('name', 'Technical-Professional Track (TechPro)')->first()->id;

        // Cluster IDs
        $artsId = Cluster::where('name', 'Arts, Social Sciences, and Humanities')->first()->id;
        $businessId = Cluster::where('name', 'Business & Entrepreneurship')->first()->id;
        $stemId = Cluster::where('name', 'STEM (Science, Technology, Engineering, Mathematics)')->first()->id;
        $sportsId = Cluster::where('name', 'Sports, Health, and Wellness')->first()->id;
        $ictId = Cluster::where('name', 'ICT Support and Programming')->first()->id;
        $hospitalityId = Cluster::where('name', 'Hospitality and Tourism')->first()->id;
        $agriId = Cluster::where('name', 'Agri-Fishery Business and Food Innovation')->first()->id;
        $industrialId = Cluster::where('name', 'Industrial and Construction Technologies')->first()->id;
        $creativeId = Cluster::where('name', 'Creative Arts and Design Technologies')->first()->id;
        $autoId = Cluster::where('name', 'Automotive and Small Engine Technologies')->first()->id;

        $electives = [

            // --- Academic Track Example Electives ---

            // Arts, Social Sciences, Humanities
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Contemporary Literature 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Creative Composition 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Filipino Identity Through the Arts', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Malikhaing Pagsulat', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Contemporary Literature 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Introduction to Philosophy', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Leadership and Management in the Arts', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Social Sciences (Theory and Practice)', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $artsId, 'academic_year_id' => $academicYearId, 'name' => 'Philippine Governance (Politics and Governance)', 'created_at' => now(), 'updated_at' => now()],

            // Business & Entrepreneurship
            ['track_id' => $academicId, 'cluster_id' => $businessId, 'academic_year_id' => $academicYearId, 'name' => 'Business 1: Basic Accounting', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $businessId, 'academic_year_id' => $academicYearId, 'name' => 'Entrepreneurship', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $businessId, 'academic_year_id' => $academicYearId, 'name' => 'Introduction to Organization and Management', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $businessId, 'academic_year_id' => $academicYearId, 'name' => 'Business 2: Business Finance and Income Taxation', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $businessId, 'academic_year_id' => $academicYearId, 'name' => 'Business 3: Business Economics', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $businessId, 'academic_year_id' => $academicYearId, 'name' => 'Contemporary Marketing', 'created_at' => now(), 'updated_at' => now()],

            // STEM
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Pre-calculus 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Pre-calculus 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Biology 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Biology 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Chemistry 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Chemistry 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Earth and Space Science 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Earth and Space Science 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Physics 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Physics 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Advanced Mathematics 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Advanced Mathematics 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Trigonometry 1', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Trigonometry 2', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $stemId, 'academic_year_id' => $academicYearId, 'name' => 'Database Management', 'created_at' => now(), 'updated_at' => now()],

            // Sports, Health, & Wellness
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Human Movement 1: Basic Anatomy in Sports and Exercise', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Human Movement 2: Motor Skills Development', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Physical Education 1: Fitness and Recreation', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Physical Education 2: Sports and Dance', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Exercise and Sports Programming', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Sports Coaching', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Sports Officiating', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $academicId, 'cluster_id' => $sportsId, 'academic_year_id' => $academicYearId, 'name' => 'Safety and First Aid', 'created_at' => now(), 'updated_at' => now()],

            // --- TechPro Track Example Electives ---

            // ICT Support & Programming
            ['track_id' => $techproId, 'cluster_id' => $ictId, 'academic_year_id' => $academicYearId, 'name' => 'Computer Systems Servicing – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $ictId, 'academic_year_id' => $academicYearId, 'name' => 'Programming (Java, Python, etc.) – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $ictId, 'academic_year_id' => $academicYearId, 'name' => 'Web Development – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $ictId, 'academic_year_id' => $academicYearId, 'name' => 'Visual Graphic Design – NC III', 'created_at' => now(), 'updated_at' => now()],

            // Hospitality & Tourism
            ['track_id' => $techproId, 'cluster_id' => $hospitalityId, 'academic_year_id' => $academicYearId, 'name' => 'Food and Beverage Operation – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $hospitalityId, 'academic_year_id' => $academicYearId, 'name' => 'Hotel Operation (Front Office Services) – NC II', 'created_at' => now(), 'updated_at' => now()],
            // Agri-Fishery Business and Food Innovation
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Agricultural Crops Production – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Agro-entrepreneurship – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Aquaculture – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Fish Capture Operation – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Food Processing – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Organic Agriculture Production – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Poultry Production (Chicken) – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Ruminants Production – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $agriId, 'academic_year_id' => $academicYearId, 'name' => 'Swine Production – NC II', 'created_at' => now(), 'updated_at' => now()],

            // Industrial and Construction Technologies
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Carpentry – NC I & II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Construction Operation – NC I & II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Manual Metal Arc Welding – NC I & II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Technical Drafting – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Electrical Installation and Maintenance – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Mechatronics – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Domestic Refrigeration and Air-Conditioning Servicing – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $industrialId, 'academic_year_id' => $academicYearId, 'name' => 'Commercial A/C Installation and Servicing – NC III', 'created_at' => now(), 'updated_at' => now()],

            // Automotive and Small Engine Technologies
            ['track_id' => $techproId, 'cluster_id' => $autoId, 'academic_year_id' => $academicYearId, 'name' => 'Driving and Automotive Servicing – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $autoId, 'academic_year_id' => $academicYearId, 'name' => 'Automotive Servicing (Electrical Repair)', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $autoId, 'academic_year_id' => $academicYearId, 'name' => 'Automotive Servicing (Engine & Chassis Repairs)', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $autoId, 'academic_year_id' => $academicYearId, 'name' => 'Motorcycle and Small Engine Servicing – NC II', 'created_at' => now(), 'updated_at' => now()],

            // Creative Arts and Design Technologies
            ['track_id' => $techproId, 'cluster_id' => $creativeId, 'academic_year_id' => $academicYearId, 'name' => 'Animation – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $creativeId, 'academic_year_id' => $academicYearId, 'name' => 'Illustration – NC II', 'created_at' => now(), 'updated_at' => now()],
            ['track_id' => $techproId, 'cluster_id' => $creativeId, 'academic_year_id' => $academicYearId, 'name' => 'Visual Graphic Design – NC III', 'created_at' => now(), 'updated_at' => now()],

        ];

        // --- Existing code: insert all electives ---
        DB::table('electives')->insert($electives);

        // --- Attach prerequisites below ---

        // ARTS, SOCIAL SCIENCES, AND HUMANITIES
        Elective::where('name', 'Contemporary Literature 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Contemporary Literature 1')->first()?->id
            );

        Elective::where('name', 'Malikhaing Pagsulat')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Creative Composition 1')->first()?->id
            );

        Elective::where('name', 'Creative Production and Presentation')->first()
            ?->prerequisites()->attach([
                Elective::where('name', 'Creative Composition 1')->first()?->id,
                Elective::where('name', 'Filipino Identity Through the Arts')->first()?->id,
                Elective::where('name', 'Leadership and Management in the Arts')->first()?->id,
            ]);

        // STEM
        Elective::where('name', 'Pre-calculus 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Pre-calculus 1')->first()?->id
            );

        Elective::where('name', 'Trigonometry 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Trigonometry 1')->first()?->id
            );

        Elective::where('name', 'Biology 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Biology 1')->first()?->id
            );

        Elective::where('name', 'Chemistry 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Chemistry 1')->first()?->id
            );

        Elective::where('name', 'Earth and Space Science 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Earth and Space Science 1')->first()?->id
            );

        Elective::where('name', 'Physics 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Physics 1')->first()?->id
            );

        Elective::where('name', 'Advanced Mathematics 2')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Advanced Mathematics 1')->first()?->id
            );

        // BUSINESS & ENTREPRENEURSHIP
        Elective::where('name', 'Business 2: Business Finance and Income Taxation')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Business 1: Basic Accounting')->first()?->id
            );

        Elective::where('name', 'Business 3: Business Economics')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Business 1: Basic Accounting')->first()?->id
            );

        Elective::where('name', 'Contemporary Marketing')->first()
            ?->prerequisites()->attach([
                Elective::where('name', 'Business 1: Basic Accounting')->first()?->id,
                Elective::where('name', 'Introduction to Organization and Management')->first()?->id,
            ]);

        Elective::where('name', 'Entrepreneurship')->first()
            ?->prerequisites()->attach([
                Elective::where('name', 'Business 1: Basic Accounting')->first()?->id,
                Elective::where('name', 'Introduction to Organization and Management')->first()?->id,
            ]);

        // SPORTS, HEALTH, AND WELLNESS
        Elective::where('name', 'Exercise and Sports Programming')->first()
            ?->prerequisites()->attach([
                Elective::where('name', 'Human Movement 1: Basic Anatomy in Sports and Exercise')->first()?->id,
                Elective::where('name', 'Human Movement 2: Motor Skills Development')->first()?->id,
            ]);

        // FIELD EXPERIENCE
        Elective::where('name', 'Field Exposure (Off-Campus)')->first()
            ?->prerequisites()->attach(
                Elective::where('name', 'Field Exposure (In-Campus)')->first()?->id
            );
    }
}
