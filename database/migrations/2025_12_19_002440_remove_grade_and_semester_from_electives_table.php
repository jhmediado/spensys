<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('electives', function (Blueprint $table) {
            if (Schema::hasColumn('electives', 'grade_level')) {
                $table->dropColumn('grade_level');
            }

            if (Schema::hasColumn('electives', 'semester')) {
                $table->dropColumn('semester');
            }
        });
    }

    public function down()
    {
        Schema::table('electives', function (Blueprint $table) {
            $table->string('grade_level')->nullable();
            $table->string('semester')->nullable();
        });
    }
};
