<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\AcademicYear;

class AcademicYearSeeder extends Seeder
{
    public function run(): void
    {
        // Semester 1: Starts today, 90 days duration
        $sem1_start = Carbon::now()->startOfDay();
        $sem1_end = (clone $sem1_start)->addDays(89); // 90 days total

        // Semester 2: Starts 2 weeks after sem1 ends, also 90 days
        $sem2_start = (clone $sem1_end)->addDays(15);
        $sem2_end = (clone $sem2_start)->addDays(89);

        // Academic year label (e.g., "2024-2025")
        $year_label = $sem1_start->format('Y') . '-' . $sem2_end->format('Y');

        AcademicYear::create([
            'year_label'         => $year_label,
            'sem1_start_date'    => $sem1_start->toDateString(),
            'sem1_end_date'      => $sem1_end->toDateString(),
            'sem2_start_date'    => $sem2_start->toDateString(),
            'sem2_end_date'      => $sem2_end->toDateString(),
        ]);
    }
}
