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
        // Change test_subtype to enum for X-Ray types
        DB::statement("ALTER TABLE lab_tests MODIFY COLUMN test_subtype ENUM('periapical', 'bitewing', 'panoramic') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to string
        DB::statement("ALTER TABLE lab_tests MODIFY COLUMN test_subtype VARCHAR(255) NULL");
    }
};