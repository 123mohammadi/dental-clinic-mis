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
            $table->string('file_number')->nullable()->after('patient_id');
            $table->string('father_name')->nullable()->after('name');
            $table->string('nationality')->nullable()->after('father_name');
            $table->string('id_number')->nullable()->after('nationality'); // passport or ID
            $table->string('province')->nullable()->after('address');
            $table->string('city')->nullable()->after('province');
            $table->string('district')->nullable()->after('city');
            $table->string('alt_phone')->nullable()->after('phone');
            $table->text('family_medical_history')->nullable()->after('medical_conditions');
            $table->json('insurance_info')->nullable()->after('family_medical_history');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'file_number',
                'father_name',
                'nationality',
                'id_number',
                'province',
                'city',
                'district',
                'alt_phone',
                'family_medical_history',
                'insurance_info'
            ]);
        });
    }
};