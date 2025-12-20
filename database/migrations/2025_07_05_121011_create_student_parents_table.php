<?php

use App\Models\Student;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('student_parents', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Student::class)->constrained()->onDelete('cascade');
            $table->string('fa_full_name')->nullable();
            $table->string('fa_contact_num')->nullable();
            $table->string('fa_occupation')->nullable();
            $table->string('ma_maiden_name')->nullable();
            $table->string('ma_contact_number')->nullable();
            $table->string('ma_occupation')->nullable();
            $table->string('guardian')->nullable();
            $table->string('relationship_w_guardian')->nullable();
            $table->string('guardian_contact_num')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_parents');
    }
};
