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
            $table->date('date_of_birth')->nullable()->after('age');
            $table->text('chronic_diseases')->nullable()->after('allergies');
            $table->string('patient_id')->unique()->after('id');
            $table->enum('status', ['active', 'inactive'])->default('active')->after('chronic_diseases');
            $table->string('qr_code')->nullable()->after('status');
            $table->json('documents')->nullable()->after('qr_code');

            // Add indexes for performance
            $table->index(['name', 'phone', 'email'], 'idx_patients_search');
            $table->index('patient_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropIndex(['name', 'phone', 'email']);
            $table->dropIndex(['patient_id']);
            $table->dropIndex(['status']);
            $table->dropColumn(['date_of_birth', 'chronic_diseases', 'patient_id', 'status', 'qr_code', 'documents']);
        });
    }
};
