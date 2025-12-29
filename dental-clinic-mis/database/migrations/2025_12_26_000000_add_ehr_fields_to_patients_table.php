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
        Schema::table('patients', function (Blueprint $table) {
            // Current medications
            $table->json('current_medications')->nullable()->after('chronic_diseases');

            // Medical conditions (expanding chronic_diseases)
            $table->json('medical_conditions')->nullable()->after('current_medications');

            // Dental photos and X-Ray records
            $table->json('dental_photos')->nullable()->after('medical_conditions');
            $table->json('xray_records')->nullable()->after('dental_photos');

            // Treatment notes and plans
            $table->text('treatment_notes')->nullable()->after('xray_records');
            $table->text('treatment_plan')->nullable()->after('treatment_notes');

            // Emergency contact details (expanding existing fields)
            $table->string('emergency_contact_relationship')->nullable()->after('emergency_phone');
            $table->string('emergency_contact_address')->nullable()->after('emergency_contact_relationship');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'current_medications',
                'medical_conditions',
                'dental_photos',
                'xray_records',
                'treatment_notes',
                'treatment_plan',
                'emergency_contact_relationship',
                'emergency_contact_address'
            ]);
        });
    }
};