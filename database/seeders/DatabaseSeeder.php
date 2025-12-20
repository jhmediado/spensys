<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Clean up uploaded requirements
        Storage::disk('public')->deleteDirectory('student-requirements');

        $this->call([

            // 🔐 Core system
            AcademicYearSeeder::class,
            // RoleSeeder::class, // enable if needed
            AdminSeeder::class,

            // 🧭 Structure
            TrackSeeder::class,
            ClusterSeeder::class,

            // 📚 Subjects & Teachers
            CoreSubjectSeeder::class,
            SubjectSeeder::class,
            TeacherSeeder::class,
            ElectiveSeeder::class,

            // 🔗 Relations
            AssignSubjectToClustersSeeder::class,

            // 👨‍🎓 Students (last)
            StudentSeeder::class,

            // Optional future
            // SectionSeeder::class,
            // StrandSubjectSeeder::class,
        ]);
    }
}
