<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            // Add grading period fields
            $table->timestamp('q1_start')->nullable();
            $table->timestamp('q1_end')->nullable();
            $table->timestamp('q2_start')->nullable();
            $table->timestamp('q2_end')->nullable();
            $table->timestamp('q3_start')->nullable();
            $table->timestamp('q3_end')->nullable();
            $table->timestamp('q4_start')->nullable();
            $table->timestamp('q4_end')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'q1_start',
                'q1_end',
                'q2_start',
                'q2_end',
                'q3_start',
                'q3_end',
                'q4_start',
                'q4_end'
            ]);
        });
    }
};
