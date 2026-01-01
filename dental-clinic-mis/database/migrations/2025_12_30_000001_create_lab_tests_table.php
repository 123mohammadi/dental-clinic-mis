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
        Schema::create('lab_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('treatment_id')->nullable()->constrained()->onDelete('set null');
            $table->string('test_type'); // X-Ray, CT Scan, MRI, OPG, Cephalometric, Blood Test, Biopsy
            $table->string('test_subtype')->nullable(); // Periapical, Bitewing, Panoramic, etc.
            $table->dateTime('test_date');
            $table->string('scan_location')->nullable(); // for X-Ray
            $table->text('results')->nullable();
            $table->text('report_details')->nullable();
            $table->json('images')->nullable(); // digital files
            $table->decimal('cost', 10, 2)->nullable();
            $table->string('technician_name')->nullable();
            $table->dateTime('report_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'test_date']);
            $table->index('doctor_id');
            $table->index('test_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_tests');
    }
};