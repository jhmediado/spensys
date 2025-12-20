<?php

require_once 'vendor/autoload.php';

// Load Laravel
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$currentYear = \App\Models\AcademicYear::getCurrentAcademicYear();

echo "=== SECTIONING DEBUG ===\n";
echo "Current Academic Year: " . ($currentYear ? $currentYear->year_label : 'None') . "\n\n";

// Check all students
$allStudents = \App\Models\Student::count();
echo "Total Students: {$allStudents}\n";

// Check enrollments
$allEnrollments = \App\Models\StudentEnrollment::where('academic_year_id', $currentYear->id)->count();
echo "Total Enrollments (current year): {$allEnrollments}\n";

$enrolledStudents = \App\Models\StudentEnrollment::where('academic_year_id', $currentYear->id)
    ->where('is_enrolled', true)->count();
echo "Enrolled Students (is_enrolled=true): {$enrolledStudents}\n";

$passedStudents = \App\Models\Student::where('is_passed', 1)->count();
echo "Passed Students (is_passed=1): {$passedStudents}\n\n";

// Check by grade level
foreach ([11, 12] as $grade) {
    echo "=== GRADE {$grade} ===\n";
    
    $gradeEnrollments = \App\Models\StudentEnrollment::join('students', 'students.id', '=', 'student_enrollments.student_id')
        ->where('student_enrollments.academic_year_id', $currentYear->id)
        ->where('student_enrollments.grade_level', $grade)
        ->where('students.is_passed', 1)
        ->where('student_enrollments.is_enrolled', 1)
        ->whereNotNull('student_enrollments.cluster_id')
        ->select('student_enrollments.*', 'students.first_name', 'students.last_name')
        ->get();
    
    echo "Eligible for sectioning: " . $gradeEnrollments->count() . "\n";
    
    foreach ($gradeEnrollments as $enrollment) {
        $cluster = \App\Models\Cluster::find($enrollment->cluster_id);
        echo "  - {$enrollment->first_name} {$enrollment->last_name} (Cluster: " . ($cluster ? $cluster->name : 'Unknown') . ")\n";
    }
    echo "\n";
}

echo "=== SECTIONS CREATED ===\n";
$sections = \App\Models\Section::where('academic_year_id', $currentYear->id)->get();
foreach ($sections as $section) {
    $studentCount = \App\Models\StudentSectionAssignment::where('section_id', $section->id)
        ->where('academic_year_id', $currentYear->id)->count();
    echo "Section: {$section->name} - {$studentCount} students\n";
}