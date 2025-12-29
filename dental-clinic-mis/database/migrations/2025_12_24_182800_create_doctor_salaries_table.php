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
        Schema::create('doctor_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
            $table->enum('salary_type', ['fixed', 'per_patient', 'per_procedure', 'percentage', 'hybrid']);
            $table->decimal('base_salary', 10, 2)->nullable(); // For fixed and hybrid
            $table->decimal('commission_percentage', 5, 2)->nullable(); // For percentage and hybrid
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->integer('working_days_per_week')->default(5);
            $table->decimal('daily_working_hours', 4, 2)->default(8.00);
            $table->decimal('overtime_rate', 5, 2)->default(1.50); // Multiplier
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_salaries');
    }
};