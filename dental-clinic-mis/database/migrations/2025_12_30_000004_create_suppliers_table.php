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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('contact_person_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('product_service_type'); // medical_supplies, dental_equipment, medicines, cleaning_supplies, etc.
            $table->text('contract_details')->nullable();
            $table->string('payment_terms')->nullable(); // net_30, net_60, cash, etc.
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->decimal('outstanding_balance', 10, 2)->default(0);
            $table->date('last_purchase_date')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['company_name', 'status']);
            $table->index('product_service_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};