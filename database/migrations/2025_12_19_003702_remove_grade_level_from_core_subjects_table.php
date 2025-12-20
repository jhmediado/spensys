<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('core_subjects', function (Blueprint $table) {
            $table->dropColumn('grade_level');
        });
    }

    public function down()
    {
        Schema::table('core_subjects', function (Blueprint $table) {
            $table->string('grade_level')->nullable();
        });
    }
};
