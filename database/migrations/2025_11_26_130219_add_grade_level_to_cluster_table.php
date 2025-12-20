<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('cluster', function (Blueprint $table) {
            $table->integer('grade_level')->nullable()->after('track_id');
        });
    }

    public function down()
    {
        Schema::table('cluster', function (Blueprint $table) {
            $table->dropColumn('grade_level');
        });
    }
};