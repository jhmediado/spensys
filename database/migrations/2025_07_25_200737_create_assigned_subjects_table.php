<?php

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Track;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('assigned_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Track::class)->constrained('track')->onDelete('cascade');
            $table->foreignIdFor(Cluster::class)->nullable('cluster')->constrained()->onDelete('cascade');

            // For a flexible subject assignment (core or elective):
            $table->morphs('subject'); // will create subject_id and subject_type (Eloquent morphs)

            $table->foreignIdFor(AcademicYear::class)->constrained()->onDelete('cascade');
            $table->string('semester'); // or unsignedTinyInteger if you want (1/2)
            $table->string('grade_level')->nullable(); // or unsignedTinyInteger if you want (7-10)
            $table->timestamps();

            $table->unique([
                'track_id',
                'cluster_id',
                'subject_id',
                'subject_type',
                'academic_year_id',
                'grade_level'
            ], 'unique_assigned_subject');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assigned_subjects');
    }
};
