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
        Schema::create('revenues', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('source'); // patient_treatment, lab_services, medicine_sales, other
            $table->foreignId('patient_id')->nullable()->constrained()->onDelete('set null');
            $table->text('description');
            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->nullable(); // cash, card, bank_transfer, check, online
            $table->string('reference_number')->nullable();
            $table->string('received_by');
            $table->string('receipt_number')->nullable();
            $table->string('category')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['date', 'source']);
            $table->index('patient_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revenues');
    }
};