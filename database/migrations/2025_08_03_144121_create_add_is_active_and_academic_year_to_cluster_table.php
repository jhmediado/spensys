<?php

use App\Models\AcademicYear;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('cluster', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->foreignIdFor(AcademicYear::class)->nullable()->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('cluster', function (Blueprint $table) {
            $table->dropColumn('is_active');
            $table->dropForeign(['academic_year_id']);
            $table->dropColumn('academic_year_id');
        });
    }
};