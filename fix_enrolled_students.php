<?php

require_once 'vendor/autoload.php';

// Load Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

// Update all approved students to be enrolled
$updated = DB::table('student_enrollments')
    ->join('students', 'students.id', '=', 'student_enrollments.student_id')
    ->where('students.is_passed', 1)
    ->update(['student_enrollments.is_enrolled' => true]);

echo "Updated {$updated} enrollment records to set is_enrolled = true\n";

// Also create missing enrollment records for approved students without enrollments
$currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();
if ($currentYear) {
    $approvedStudentsWithoutEnrollment = \App\Models\Student::where('is_passed', 1)
        ->whereDoesntHave('enrollments', function($q) use ($currentYear) {
            $q->where('academic_year_id', $currentYear->id);
        })
        ->get();
    
    foreach ($approvedStudentsWithoutEnrollment as $student) {
        \App\Models\StudentEnrollment::create([
            'student_id' => $student->id,
            'academic_year_id' => $currentYear->id,
            'grade_level' => $student->current_grade_level ?? 11,
            'track_id' => $student->track_id,
            'cluster_id' => $student->cluster_id,
            'enrollment_number' => date('Y') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
            'learner_status' => 'New',
            'is_enrolled' => true,
        ]);
    }
    
    echo "Created " . $approvedStudentsWithoutEnrollment->count() . " missing enrollment records\n";
}

echo "Fix completed!\n";