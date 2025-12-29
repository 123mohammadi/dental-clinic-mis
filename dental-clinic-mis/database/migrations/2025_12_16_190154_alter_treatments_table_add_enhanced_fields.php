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
        Schema::table('treatments', function (Blueprint $table) {
            // Add missing fields
            $table->enum('procedure_type', ['cleaning', 'filling', 'extraction', 'root_canal', 'orthodontics', 'custom'])->default('cleaning')->after('treatment_type_id');
            $table->decimal('cost', 10, 2)->nullable()->after('images');
            $table->enum('status', ['pending', 'completed', 'follow_up'])->default('pending')->after('cost');

            // Add indexes for performance
            $table->index(['patient_id', 'treatment_date']);
            $table->index(['doctor_id', 'treatment_date']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treatments', function (Blueprint $table) {
            $table->dropIndex(['patient_id', 'treatment_date']);
            $table->dropIndex(['doctor_id', 'treatment_date']);
            $table->dropIndex(['status']);
            $table->dropColumn(['procedure_type', 'cost', 'status']);
        });
    }
};
