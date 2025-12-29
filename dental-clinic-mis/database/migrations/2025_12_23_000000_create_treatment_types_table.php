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
        if (!Schema::hasTable('treatment_types')) {
            Schema::create('treatment_types', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->decimal('cost', 10, 2)->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('treatment_types', function (Blueprint $table) {
                if (!Schema::hasColumn('treatment_types', 'name')) {
                    $table->string('name');
                }
                if (!Schema::hasColumn('treatment_types', 'cost')) {
                    $table->decimal('cost', 10, 2)->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treatment_types');
    }
};