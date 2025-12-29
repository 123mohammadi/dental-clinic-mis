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
        if (!Schema::hasTable('treatments')) {
            Schema::create('treatments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('patient_id')->constrained()->onDelete('cascade');
                $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
                $table->foreignId('treatment_type_id')->nullable()->constrained()->onDelete('set null');
                $table->foreignId('doctor_id')->constrained('users')->onDelete('cascade');
                $table->date('treatment_date');
                $table->text('notes')->nullable();
                $table->text('medications')->nullable();
                $table->json('images')->nullable();
                $table->date('follow_up_date')->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatments');
    }
};