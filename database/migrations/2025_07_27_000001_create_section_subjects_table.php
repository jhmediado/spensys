<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('section_subjects', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('section_id');
            $table->unsignedBigInteger('assigned_subject_id')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->unsignedBigInteger('academic_year_id');
            $table->string('semester', 10);
            $table->string('grade_level', 10);
            $table->timestamps();

            // Foreign keys
            $table->foreign('section_id')->references('id')->on('sections')->onDelete('cascade');
            $table->foreign('assigned_subject_id')->references('id')->on('assigned_subjects')->onDelete('cascade');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('academic_year_id')->references('id')->on('academic_years')->onDelete('cascade');

            // Unique: one subject per section per year per semester
            $table->unique(['section_id', 'assigned_subject_id', 'academic_year_id', 'semester'], 'sec_subj_year_sem_unique');

            // Index for common query patterns (optional but recommended)
            $table->index(['academic_year_id', 'section_id', 'semester'], 'ay_section_semester_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('section_subjects');
    }
};
