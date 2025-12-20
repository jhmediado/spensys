<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table) {

            // ✅ Remove track_id safely
            if (Schema::hasColumn('employees', 'track_id')) {
                $table->dropForeign(['track_id']);
                $table->dropColumn('track_id');
            }

            // ✅ Add cluster_id if missing
            if (! Schema::hasColumn('employees', 'cluster_id')) {
                $table->foreignId('cluster_id')
                    ->nullable()
                    ->after('specialization')
                    ->constrained('clusters')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {

            // Rollback: remove cluster_id
            if (Schema::hasColumn('employees', 'cluster_id')) {
                $table->dropForeign(['cluster_id']);
                $table->dropColumn('cluster_id');
            }

            // Rollback: restore track_id
            if (! Schema::hasColumn('employees', 'track_id')) {
                $table->foreignId('track_id')
                    ->nullable()
                    ->after('specialization')
                    ->constrained('tracks')
                    ->nullOnDelete();
            }
        });
    }
};
