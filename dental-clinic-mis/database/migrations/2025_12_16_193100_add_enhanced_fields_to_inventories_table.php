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
        Schema::table('inventories', function (Blueprint $table) {
            $table->string('subcategory')->nullable()->after('category');
            $table->string('qr_code')->nullable()->after('barcode');
            $table->string('supplier_name')->nullable()->after('supplier');
            $table->string('supplier_contact')->nullable()->after('supplier_name');
            $table->string('supplier_email')->nullable()->after('supplier_contact');
            $table->string('location')->nullable()->after('supplier_email');
            $table->date('manufacture_date')->nullable()->after('expiry_date');
            $table->string('batch_number')->nullable()->after('manufacture_date');
            $table->string('serial_number')->nullable()->after('batch_number');
            $table->integer('minimum_stock')->default(0)->after('reorder_level');
            $table->integer('maximum_stock')->nullable()->after('minimum_stock');
            $table->string('unit_of_measure')->default('pieces')->after('maximum_stock');
            $table->boolean('is_active')->default(true)->after('unit_of_measure');
            $table->boolean('requires_prescription')->default(false)->after('is_active');
            $table->text('storage_conditions')->nullable()->after('requires_prescription');
            $table->integer('shelf_life_days')->nullable()->after('storage_conditions');

            // Add indexes for better performance
            $table->index(['category', 'is_active']);
            $table->index(['supplier_name']);
            $table->index(['expiry_date']);
            $table->index(['quantity', 'reorder_level']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventories', function (Blueprint $table) {
            $table->dropIndex(['category', 'is_active']);
            $table->dropIndex(['supplier_name']);
            $table->dropIndex(['expiry_date']);
            $table->dropIndex(['quantity', 'reorder_level']);

            $table->dropColumn([
                'subcategory',
                'qr_code',
                'supplier_name',
                'supplier_contact',
                'supplier_email',
                'location',
                'manufacture_date',
                'batch_number',
                'serial_number',
                'minimum_stock',
                'maximum_stock',
                'unit_of_measure',
                'is_active',
                'requires_prescription',
                'storage_conditions',
                'shelf_life_days',
            ]);
        });
    }
};
