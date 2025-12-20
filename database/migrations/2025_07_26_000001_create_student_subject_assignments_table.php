<?php

use App\Models\AcademicYear;
use App\Models\AssignedSubject;
use App\Models\Employee;
use App\Models\Student;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_subject_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Student::class)->constrained()->onDelete('cascade');
            $table->foreignIdFor(AssignedSubject::class)->constrained('assigned_subjects')->onDelete('cascade');
            $table->foreignIdFor(Employee::class)->nullable()->constrained('employees')->nullOnDelete();

            $table->foreignIdFor(AcademicYear::class)->constrained()->onDelete('cascade');
            $table->string('semester');
            $table->string('grade_level');

            $table->decimal('q1', 5, 2)->nullable();
            $table->decimal('q2', 5, 2)->nullable();
            $table->decimal('q3', 5, 2)->nullable();
            $table->decimal('q4', 5, 2)->nullable();
            $table->timestamps();

            $table->unique([
                'student_id',
                'assigned_subject_id',
                'academic_year_id',
                'semester'
            ], 'unique_stud_subj_year_sem');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_subject_assignments');
    }
};
