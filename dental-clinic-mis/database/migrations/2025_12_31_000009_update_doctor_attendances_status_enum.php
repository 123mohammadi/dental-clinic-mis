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
        // Change the enum values for status column
        DB::statement("ALTER TABLE doctor_attendances MODIFY COLUMN status ENUM('present', 'absent', 'leave', 'sick') NOT NULL DEFAULT 'absent'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to previous enum values
        DB::statement("ALTER TABLE doctor_attendances MODIFY COLUMN status ENUM('present', 'absent', 'leave', 'half_day') NOT NULL DEFAULT 'absent'");
    }
};