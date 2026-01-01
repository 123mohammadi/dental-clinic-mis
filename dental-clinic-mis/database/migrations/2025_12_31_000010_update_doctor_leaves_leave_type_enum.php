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
        // Change leave_type to enum
        DB::statement("ALTER TABLE doctor_leaves MODIFY COLUMN leave_type ENUM('regular', 'sick', 'emergency') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to string
        DB::statement("ALTER TABLE doctor_leaves MODIFY COLUMN leave_type VARCHAR(255) NOT NULL");
    }
};