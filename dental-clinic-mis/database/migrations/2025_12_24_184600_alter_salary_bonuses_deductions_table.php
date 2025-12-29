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
        Schema::table('salary_bonuses_deductions', function (Blueprint $table) {
            $table->dropForeign(['doctor_id']);
            $table->dropColumn('doctor_id');
            $table->foreignId('doctor_salary_id')->constrained('doctor_salaries')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('salary_bonuses_deductions', function (Blueprint $table) {
            $table->dropForeign(['doctor_salary_id']);
            $table->dropColumn('doctor_salary_id');
            $table->foreignId('doctor_id')->constrained('doctors')->onDelete('cascade');
        });
    }
};