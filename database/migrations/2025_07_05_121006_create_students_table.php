<?php

use App\Models\User;
use App\Models\StudentParent;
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
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // 🔗 Relationships
            $table->foreignIdFor(User::class)
                  ->nullable()
                  ->constrained()
                  ->onDelete('cascade');

       

            // 🧍 Personal details
            $table->string('LRN')->unique()->nullable();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('suffix', 50)->nullable();
            $table->enum('sex', ['Male', 'Female'])->nullable();
            $table->date('date_of_birth')->nullable();
            $table->integer('age')->nullable();
            $table->string('place_of_birth')->nullable();
            $table->string('religion')->nullable();
            $table->string('contact_number')->nullable();

            // ⚙️ Special attributes
            $table->boolean('is_disabled')->default(false)->nullable();
            $table->boolean('is_4ps')->nullable();
            $table->boolean('is_indigenous')->nullable();
            $table->string('ip_ic')->nullable();
            $table->boolean('is_passed')->nullable()->default(null);

            // 🏠 Address
            $table->string('house_address')->nullable();
            $table->string('barangay')->nullable();
            $table->string('city')->nullable();
            $table->string('province')->nullable();
            $table->boolean('is_same_address')->nullable();
            $table->string('zipcode')->nullable();

            // 🏫 Academic background (JHS)
            $table->decimal('jhs_average', 5, 2)->nullable();
            $table->unsignedInteger('rank')->nullable();
            $table->string('jhs_completion')->nullable();
            $table->string('jhs_school_name')->nullable();
            $table->string('jhs_type')->nullable(); // public/private
            $table->string('jhs_address')->nullable();
            $table->string('jhs_last_school_year_attended')->nullable();
            $table->string('jhs_school_id')->nullable();

            // ⚡ Optional quick reference
            $table->string('current_grade_level')->nullable();
            
            $table->string('profile_photo_url')->nullable();
            $table->boolean('is_graduated')->default(0);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};