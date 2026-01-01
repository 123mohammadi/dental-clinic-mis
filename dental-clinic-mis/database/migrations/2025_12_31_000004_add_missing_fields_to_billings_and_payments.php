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
        // Add to billings
        Schema::table('billings', function (Blueprint $table) {
            $table->json('services')->nullable()->after('treatment_id'); // list of services with name, qty, unit_price, total
            $table->string('discount_reason')->nullable()->after('discount');
        });

        // Add to payments
        Schema::table('payments', function (Blueprint $table) {
            $table->time('payment_time')->nullable()->after('payment_date');
            $table->foreignId('received_by')->nullable()->constrained('users')->onDelete('set null')->after('payment_method');
            $table->string('receipt_number')->nullable()->after('received_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('billings', function (Blueprint $table) {
            $table->dropColumn(['services', 'discount_reason']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['received_by']);
            $table->dropColumn(['payment_time', 'received_by', 'receipt_number']);
        });
    }
};