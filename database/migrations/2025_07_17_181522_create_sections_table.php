<?php

use App\Models\AcademicYear;
use App\Models\Cluster;
use App\Models\Strand;
use App\Models\Track;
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
        Schema::create('sections', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignIdFor(Cluster::class)->constrained()->onDelete('cascade');
            $table->foreignId('adviser_id')->nullable()->constrained('employees')->onDelete('set null');
            $table->string('grade_level')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sections');
    }
};
