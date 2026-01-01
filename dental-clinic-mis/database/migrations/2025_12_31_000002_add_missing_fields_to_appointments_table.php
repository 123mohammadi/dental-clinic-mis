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
        Schema::table('appointments', function (Blueprint $table) {
            $table->integer('queue_number')->nullable()->after('appointment_type');
            $table->text('complaint')->nullable()->after('queue_number');
            $table->date('scheduled_date')->nullable()->after('complaint');
            $table->foreignId('scheduled_by')->nullable()->constrained('users')->onDelete('set null')->after('scheduled_date');
            $table->enum('reminder_status', ['pending', 'sent', 'failed'])->default('pending')->after('scheduled_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['scheduled_by']);
            $table->dropColumn(['queue_number', 'complaint', 'scheduled_date', 'scheduled_by', 'reminder_status']);
        });
    }
};