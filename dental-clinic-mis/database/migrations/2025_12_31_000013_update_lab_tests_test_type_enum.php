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
        // Change test_type to enum with specific lab and imaging types
        DB::statement("ALTER TABLE lab_tests MODIFY COLUMN test_type ENUM('x_ray', 'ct_scan', 'mri', 'opg', 'cephalometric', 'blood_test', 'biopsy') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to string
        DB::statement("ALTER TABLE lab_tests MODIFY COLUMN test_type VARCHAR(255) NOT NULL");
    }
};