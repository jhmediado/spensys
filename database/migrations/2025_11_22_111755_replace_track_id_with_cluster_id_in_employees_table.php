<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Drop the track_id foreign key and column
            $table->dropForeign(['track_id']);
            $table->dropColumn('track_id');
            
            // Add cluster_id foreign key
            $table->foreignId('cluster_id')->nullable()->after('specialization')->constrained('cluster')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('employees', function (Blueprint $table) {
            // Drop cluster_id
            $table->dropForeign(['cluster_id']);
            $table->dropColumn('cluster_id');
            
            // Restore track_id
            $table->foreignId('track_id')->nullable()->after('specialization')->constrained('track')->onDelete('set null');
        });
    }
};