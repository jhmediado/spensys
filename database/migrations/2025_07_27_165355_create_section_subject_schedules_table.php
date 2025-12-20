<?php

use App\Models\AssignedSubject;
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
        Schema::create('section_subject_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_subject_id')->constrained('section_subjects')->onDelete('cascade');
            $table->string('day_of_week');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();

            $table->unique(['section_subject_id', 'day_of_week', 'start_time', 'end_time'], 'unique_section_subject_schedule');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('section_subject_schedules');
    }
};
