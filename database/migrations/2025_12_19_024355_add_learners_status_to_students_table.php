<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (! Schema::hasColumn('students', 'learners_status')) {
                $table->string('learners_status', 20)
                    ->nullable()
                    ->after('current_grade_level')
                    ->comment('New | Regular | Transferee');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'learners_status')) {
                $table->dropColumn('learners_status');
            }
        });
    }
};
