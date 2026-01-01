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
        Schema::table('users', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('name');
            $table->string('id_number')->nullable()->after('father_name');
            $table->date('date_of_birth')->nullable()->after('id_number');
            $table->text('address')->nullable()->after('date_of_birth');
            $table->string('alt_phone')->nullable()->after('phone');
            $table->string('specialization')->nullable()->after('alt_phone'); // for doctors
            $table->string('license_number')->nullable()->after('specialization');
            $table->string('education_degree')->nullable()->after('license_number');
            $table->integer('experience_years')->nullable()->after('education_degree');
            $table->date('hire_date')->nullable()->after('experience_years');
            $table->decimal('salary', 10, 2)->nullable()->after('hire_date');
            $table->enum('salary_type', ['monthly', 'daily', 'hourly'])->nullable()->after('salary');
            $table->json('working_hours')->nullable()->after('salary_type');
            $table->json('bank_account')->nullable()->after('working_hours');
            $table->enum('staff_status', ['active', 'inactive', 'leave'])->default('active')->after('bank_account');
            $table->json('additional_skills')->nullable()->after('staff_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'id_number',
                'date_of_birth',
                'address',
                'alt_phone',
                'specialization',
                'license_number',
                'education_degree',
                'experience_years',
                'hire_date',
                'salary',
                'salary_type',
                'working_hours',
                'bank_account',
                'staff_status',
                'additional_skills'
            ]);
        });
    }
};