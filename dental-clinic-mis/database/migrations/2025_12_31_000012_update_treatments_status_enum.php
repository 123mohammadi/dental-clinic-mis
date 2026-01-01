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
        // Change status to enum with new values
        DB::statement("ALTER TABLE treatments MODIFY COLUMN status ENUM('started', 'ongoing', 'completed') NOT NULL DEFAULT 'started'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to previous enum
        DB::statement("ALTER TABLE treatments MODIFY COLUMN status ENUM('pending', 'follow_up', 'completed') NOT NULL DEFAULT 'pending'");
    }
};