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
        Schema::table('appointments', function (Blueprint $table) {
            if (Schema::hasColumn('appointments', 'appointment_time')) {
                $table->dropColumn('appointment_time');
            }
            if (!Schema::hasColumn('appointments', 'start_time')) {
                $table->time('start_time');
            }
            if (!Schema::hasColumn('appointments', 'end_time')) {
                $table->time('end_time');
            }
            if (!Schema::hasColumn('appointments', 'treatment_type_id')) {
                $table->foreignId('treatment_type_id')->nullable()->constrained('treatment_types')->onDelete('set null');
            }
            if (!Schema::hasColumn('appointments', 'appointment_type')) {
                $table->enum('appointment_type', ['new_visit', 'follow_up', 'emergency'])->default('new_visit');
            }
            if (!Schema::hasColumn('appointments', 'cancel_reason')) {
                $table->text('cancel_reason')->nullable();
            }
            $table->enum('status', ['scheduled', 'completed', 'cancelled', 'no_show'])->default('scheduled')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['treatment_type_id']);
            $table->dropColumn(['start_time', 'end_time', 'treatment_type_id', 'appointment_type', 'cancel_reason']);
            $table->time('appointment_time');
            $table->enum('status', ['scheduled', 'completed', 'cancelled'])->default('scheduled')->change();
        });
    }
};
