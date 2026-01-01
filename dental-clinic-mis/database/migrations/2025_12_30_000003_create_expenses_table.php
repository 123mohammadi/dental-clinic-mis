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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('category'); // salaries, rent, electricity, supplies_purchase, equipment_maintenance, lab_costs, medicine_purchase, transport, marketing, internet, cleaning, commission, tax, insurance, other
            $table->text('description');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->nullable(); // cash, check, bank_transfer
            $table->string('paid_to');
            $table->string('bill_number')->nullable();
            $table->string('approved_by')->nullable();
            $table->enum('status', ['pending', 'paid'])->default('paid');
            $table->text('notes')->nullable();
            $table->json('documents')->nullable(); // receipts, bills as images/PDF
            $table->timestamps();

            $table->index(['date', 'category']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};