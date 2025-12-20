<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        // Update student_section_assignments
        Schema::table('student_section_assignments', function (Blueprint $table) {
            if (!Schema::hasColumn('student_section_assignments', 'student_enrollment_id')) {
                $table->foreignId('student_enrollment_id')
                      ->after('id')
                      ->nullable()
                      ->constrained('student_enrollments')
                      ->cascadeOnDelete();
            }
        });

        // Update student_subject_assignments
        Schema::table('student_subject_assignments', function (Blueprint $table) {
            if (!Schema::hasColumn('student_subject_assignments', 'student_enrollment_id')) {
                $table->foreignId('student_enrollment_id')
                      ->after('id')
                      ->nullable()
                      ->constrained('student_enrollments')
                      ->cascadeOnDelete();
            }
        });
    }

    public function down(): void {
        Schema::table('student_section_assignments', function (Blueprint $table) {
            if (Schema::hasColumn('student_section_assignments', 'student_enrollment_id')) {
                $table->dropForeign(['student_enrollment_id']);
                $table->dropColumn('student_enrollment_id');
            }
        });

        Schema::table('student_subject_assignments', function (Blueprint $table) {
            if (Schema::hasColumn('student_subject_assignments', 'student_enrollment_id')) {
                $table->dropForeign(['student_enrollment_id']);
                $table->dropColumn('student_enrollment_id');
            }
        });
    }
};