<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained('academic_years')->cascadeOnDelete();
            $table->string('grade_level');
            $table->foreignId('track_id')->nullable();
            $table->foreignId('cluster_id')->nullable();
            $table->string('enrollment_number')->unique()->nullable();
            $table->string('learner_status')->nullable();
            $table->boolean('is_enrolled')->nullable();
            $table->unsignedInteger('rank')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('student_enrollments');
    }
};