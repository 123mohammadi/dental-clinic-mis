<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_name');
            $table->text('description')->nullable();
            $table->string('category'); // لکه medicine, tool, material
            $table->string('barcode')->nullable()->unique();
            $table->integer('quantity')->default(0);
            $table->integer('reorder_level')->default(10); // کله چې quantity ≤ دا وي، alert
            $table->decimal('unit_price', 12, 2)->default(0.00);
            $table->string('supplier')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};