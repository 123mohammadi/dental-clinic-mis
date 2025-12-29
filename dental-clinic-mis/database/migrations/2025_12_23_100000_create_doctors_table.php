<?php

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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('doctor_id')->unique(); // Auto generated unique ID
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->text('address')->nullable();
            $table->date('hire_date')->nullable();

            // Specialization
            $table->string('primary_specialization')->nullable();
            $table->json('specializations')->nullable(); // Multiple specializations
            $table->enum('specialization_level', ['junior', 'senior', 'consultant'])->default('junior');

            // Skills & Competencies
            $table->json('clinical_skills')->nullable(); // e.g., {"root_canal": "expert", "scaling": "intermediate"}
            $table->json('technical_skills')->nullable(); // e.g., {"digital_xray": "expert", "cad_cam": "beginner"}

            // Working Hours & Availability
            $table->json('working_days')->nullable(); // e.g., ["monday", "tuesday", ...]
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->time('break_start')->nullable();
            $table->time('break_end')->nullable();
            $table->json('leave_days')->nullable(); // Dates of leave
            $table->boolean('emergency_availability')->default(false);

            // Documents & Certifications
            $table->json('documents')->nullable(); // File paths
            $table->date('license_expiry')->nullable();

            // System Settings
            $table->json('system_settings')->nullable(); // notification prefs, appointment limit, etc.

            // Privacy Settings
            $table->boolean('can_edit_own_profile')->default(true);
            $table->boolean('can_view_own_patients_only')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};