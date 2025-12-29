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
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->string('prescription_number')->unique()->after('id');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null')->after('treatment_id');
            $table->text('diagnosis')->nullable()->after('medications');
            $table->text('doctor_notes')->nullable()->after('notes');
            $table->text('warnings')->nullable()->after('doctor_notes');
            $table->date('follow_up_date')->nullable()->after('warnings');
            $table->enum('pharmacy_status', ['pending', 'sent', 'dispensed', 'partial'])->default('pending')->after('status');
            $table->timestamp('dispensed_at')->nullable()->after('pharmacy_status');
            $table->text('pharmacist_notes')->nullable()->after('dispensed_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prescriptions', function (Blueprint $table) {
            $table->dropForeign(['appointment_id']);
            $table->dropColumn([
                'prescription_number',
                'appointment_id',
                'diagnosis',
                'doctor_notes',
                'warnings',
                'follow_up_date',
                'pharmacy_status',
                'dispensed_at',
                'pharmacist_notes',
            ]);
        });
    }
};