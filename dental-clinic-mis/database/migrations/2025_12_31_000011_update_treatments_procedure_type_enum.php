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
        // First, change procedure_type to VARCHAR to allow updates
        DB::statement("ALTER TABLE treatments MODIFY COLUMN procedure_type VARCHAR(255) NULL");

        // Update existing procedure_type values to match new enum
        DB::table('treatments')->where('procedure_type', 'cleaning')->update(['procedure_type' => 'scaling_polishing']);
        DB::table('treatments')->where('procedure_type', 'orthodontics')->update(['procedure_type' => 'orthodontic']);
        DB::table('treatments')->where('procedure_type', 'custom')->update(['procedure_type' => 'surgery']);

        // Change procedure_type to enum with treatment types
        DB::statement("ALTER TABLE treatments MODIFY COLUMN procedure_type ENUM('filling', 'extraction', 'root_canal', 'scaling_polishing', 'crown_bridge', 'denture', 'implant', 'orthodontic', 'surgery', 'bleaching', 'emergency') NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First, change procedure_type to VARCHAR to allow updates
        DB::statement("ALTER TABLE treatments MODIFY COLUMN procedure_type VARCHAR(255) NULL");

        // Update procedure_type values back to old enum values
        DB::table('treatments')->where('procedure_type', 'scaling_polishing')->update(['procedure_type' => 'cleaning']);
        DB::table('treatments')->where('procedure_type', 'orthodontic')->update(['procedure_type' => 'orthodontics']);
        DB::table('treatments')->whereIn('procedure_type', ['crown_bridge', 'denture', 'implant', 'surgery', 'bleaching', 'emergency'])->update(['procedure_type' => 'custom']);

        // Revert to old enum
        DB::statement("ALTER TABLE treatments MODIFY COLUMN procedure_type ENUM('cleaning', 'filling', 'extraction', 'root_canal', 'orthodontics', 'custom') NULL");
    }
};