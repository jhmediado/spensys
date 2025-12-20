<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1️⃣ Check if grade_level column exists
        if (Schema::hasColumn('cluster', 'grade_level')) {

            // 2️⃣ Check if unique index exists
            $indexExists = DB::selectOne("
                SELECT COUNT(1) AS count
                FROM information_schema.STATISTICS
                WHERE table_schema = DATABASE()
                  AND table_name = 'cluster'
                  AND index_name = 'cluster_track_grade_year_unique'
            ");

            if ($indexExists->count > 0) {
                DB::statement(
                    "ALTER TABLE cluster DROP INDEX cluster_track_grade_year_unique"
                );
            }

            // 3️⃣ Now safely drop the column
            Schema::table('cluster', function (Blueprint $table) {
                $table->dropColumn('grade_level');
            });
        }
    }

    public function down(): void
    {
        Schema::table('cluster', function (Blueprint $table) {
            $table->unsignedTinyInteger('grade_level')->nullable();
        });
    }
};
