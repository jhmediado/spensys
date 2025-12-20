<?php

use App\Models\AcademicYear;
use App\Models\Cluster;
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
        Schema::create('electives', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Track::class)
                ->constrained()
                ->onDelete('cascade');
            $table->foreignIdFor(Cluster::class)
                ->constrained()
                ->onDelete('cascade');
            $table->foreignIdFor(AcademicYear::class)
                ->constrained()
                ->onDelete('cascade');
            $table->string('name');
            $table->string('grade_level')->nullable();
            $table->string('semester')->nullable();
            $table->boolean('is_active')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('electives');
    }
};
