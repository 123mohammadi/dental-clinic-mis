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
        Schema::table('treatments', function (Blueprint $table) {
            $table->time('treatment_time')->nullable()->after('treatment_date');
            $table->foreignId('nurse_id')->nullable()->constrained('users')->onDelete('set null')->after('doctor_id');
            $table->string('tooth_number')->nullable()->after('nurse_id');
            $table->string('tooth_surface')->nullable()->after('tooth_number'); // Mesial, Distal, etc.
            $table->json('materials_used')->nullable()->after('tooth_surface');
            $table->string('anesthesia_type')->nullable()->after('materials_used');
            $table->integer('duration_minutes')->nullable()->after('anesthesia_type');
            $table->decimal('discount', 10, 2)->nullable()->after('cost');
            $table->decimal('net_cost', 10, 2)->nullable()->after('discount');
            $table->text('result')->nullable()->after('net_cost');
            $table->json('before_photos')->nullable()->after('result');
            $table->json('after_photos')->nullable()->after('before_photos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('treatments', function (Blueprint $table) {
            $table->dropForeign(['nurse_id']);
            $table->dropColumn([
                'treatment_time',
                'nurse_id',
                'tooth_number',
                'tooth_surface',
                'materials_used',
                'anesthesia_type',
                'duration_minutes',
                'discount',
                'net_cost',
                'result',
                'before_photos',
                'after_photos'
            ]);
        });
    }
};