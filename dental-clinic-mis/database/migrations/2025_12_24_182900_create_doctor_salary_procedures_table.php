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
        Schema::create('doctor_salary_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_salary_id')->constrained('doctor_salaries')->onDelete('cascade');
            $table->string('procedure_name');
            $table->decimal('price', 10, 2);
            $table->enum('share_type', ['percentage', 'fixed']);
            $table->decimal('doctor_share', 10, 2); // Percentage or fixed amount
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_salary_procedures');
    }
};