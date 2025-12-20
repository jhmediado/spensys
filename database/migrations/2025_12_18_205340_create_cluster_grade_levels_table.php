<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cluster_grade_levels', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cluster_id')
                  ->constrained('cluster')
                  ->cascadeOnDelete();
            $table->unsignedTinyInteger('grade_level'); // 11, 12
            $table->timestamps();

            $table->unique(['cluster_id', 'grade_level']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cluster_grade_levels');
    }
};
