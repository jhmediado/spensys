<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('assigned_subjects', function (Blueprint $table) {
            $table->unique([
                'track_id',
                'cluster_id',
                'academic_year_id',
                'grade_level',
                'subject_type',
                'subject_id',
            ], 'assigned_subject_unique');
        });
    }

    public function down()
    {
        Schema::table('assigned_subjects', function (Blueprint $table) {
            $table->dropUnique('assigned_subject_unique');
        });
    }

};
