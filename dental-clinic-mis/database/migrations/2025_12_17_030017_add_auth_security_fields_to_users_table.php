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
        Schema::table('users', function (Blueprint $table) {
            $table->integer('failed_attempts')->default(0)->after('is_active');
            $table->timestamp('lockout_until')->nullable()->after('failed_attempts');
            $table->timestamp('password_changed_at')->nullable()->after('lockout_until');
            $table->boolean('force_password_change')->default(false)->after('password_changed_at');
            $table->boolean('two_factor_enabled')->default(false)->after('force_password_change');
            $table->string('two_factor_secret')->nullable()->after('two_factor_enabled');
            $table->timestamp('two_factor_confirmed_at')->nullable()->after('two_factor_secret');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'failed_attempts',
                'lockout_until',
                'password_changed_at',
                'force_password_change',
                'two_factor_enabled',
                'two_factor_secret',
                'two_factor_confirmed_at'
            ]);
        });
    }
};
