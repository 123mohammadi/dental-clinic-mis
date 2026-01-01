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
        Schema::table('doctor_leaves', function (Blueprint $table) {
            if (!Schema::hasColumn('doctor_leaves', 'total_days')) {
                $table->integer('total_days')->nullable()->after('end_date');
            }
            if (!Schema::hasColumn('doctor_leaves', 'request_date')) {
                $table->date('request_date')->nullable()->after('status');
            }
            if (!Schema::hasColumn('doctor_leaves', 'approval_date')) {
                $table->date('approval_date')->nullable()->after('request_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctor_leaves', function (Blueprint $table) {
            if (Schema::hasColumn('doctor_leaves', 'total_days')) {
                $table->dropColumn('total_days');
            }
            if (Schema::hasColumn('doctor_leaves', 'request_date')) {
                $table->dropColumn('request_date');
            }
            if (Schema::hasColumn('doctor_leaves', 'approval_date')) {
                $table->dropColumn('approval_date');
            }
        });
    }
};