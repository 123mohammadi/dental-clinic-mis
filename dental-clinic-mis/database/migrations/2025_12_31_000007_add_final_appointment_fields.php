<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Modify appointment_type enum to allow new values
        DB::statement("ALTER TABLE appointments MODIFY COLUMN appointment_type ENUM('new_visit', 'follow_up', 'emergency', 'initial_examination', 'treatment') NOT NULL DEFAULT 'new_visit'");
        // Update existing appointment_type values
        DB::table('appointments')->where('appointment_type', 'new_visit')->update(['appointment_type' => 'initial_examination']);
        // Modify status enum to allow new values
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('scheduled', 'completed', 'cancelled', 'no_show', 'confirmed', 'pending', 'canceled') NOT NULL DEFAULT 'scheduled'");
        // Update existing status values
        DB::table('appointments')->where('status', 'cancelled')->update(['status' => 'canceled']);
        Schema::table('appointments', function (Blueprint $table) {
            // Add duration in minutes
            if (!Schema::hasColumn('appointments', 'duration')) {
                $table->integer('duration')->nullable()->after('end_time');
            }

            // Update appointment_type enum to include more options
            $table->enum('appointment_type', ['initial_examination', 'treatment', 'follow_up', 'emergency'])->default('initial_examination')->change();

            // Update status enum to include confirmed and pending
            $table->enum('status', ['scheduled', 'confirmed', 'pending', 'completed', 'canceled', 'no_show'])->default('scheduled')->change();

            // Add room number
            if (!Schema::hasColumn('appointments', 'room_number')) {
                $table->string('room_number')->nullable()->after('reminder_status');
            }

            // Add WhatsApp reminder status
            if (!Schema::hasColumn('appointments', 'whatsapp_reminder_status')) {
                $table->enum('whatsapp_reminder_status', ['pending', 'sent', 'failed'])->default('pending')->after('room_number');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Update appointment_type values to match old enum
        DB::table('appointments')->where('appointment_type', 'initial_examination')->update(['appointment_type' => 'new_visit']);
        DB::table('appointments')->where('appointment_type', 'treatment')->update(['appointment_type' => 'follow_up']);
        // Update status values to match old enum
        DB::table('appointments')->whereIn('status', ['confirmed', 'pending'])->update(['status' => 'scheduled']);
        DB::table('appointments')->where('status', 'canceled')->update(['status' => 'cancelled']);
        // Alter enums to old
        DB::statement("ALTER TABLE appointments MODIFY COLUMN appointment_type ENUM('new_visit', 'follow_up', 'emergency') NOT NULL DEFAULT 'new_visit'");
        DB::statement("ALTER TABLE appointments MODIFY COLUMN status ENUM('scheduled', 'completed', 'cancelled', 'no_show') NOT NULL DEFAULT 'scheduled'");
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn(['duration', 'room_number', 'whatsapp_reminder_status']);
        });
    }
};