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
        Schema::table('doctor_attendances', function (Blueprint $table) {
            if (!Schema::hasColumn('doctor_attendances', 'shift')) {
                $table->enum('shift', ['morning', 'evening', 'night'])->default('morning')->after('date');
            }
            if (!Schema::hasColumn('doctor_attendances', 'total_hours')) {
                $table->decimal('total_hours', 5, 2)->default(0)->after('check_out');
            }
            if (!Schema::hasColumn('doctor_attendances', 'overtime_hours')) {
                $table->decimal('overtime_hours', 5, 2)->default(0)->after('total_hours');
            }
            if (!Schema::hasColumn('doctor_attendances', 'clinic_id')) {
                $table->unsignedBigInteger('clinic_id')->nullable()->after('overtime_hours');
            }
            if (!Schema::hasColumn('doctor_attendances', 'department')) {
                $table->string('department')->nullable()->after('clinic_id');
            }
            if (!Schema::hasColumn('doctor_attendances', 'approved_by')) {
                $table->unsignedBigInteger('approved_by')->nullable()->after('department');
            }
            if (!Schema::hasColumn('doctor_attendances', 'locked_at')) {
                $table->timestamp('locked_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('doctor_attendances', 'created_by')) {
                $table->unsignedBigInteger('created_by')->nullable()->after('locked_at');
            }
            if (!Schema::hasColumn('doctor_attendances', 'updated_by')) {
                $table->unsignedBigInteger('updated_by')->nullable()->after('created_by');
            }

            if (!Schema::hasColumn('doctor_attendances', 'clinic_id')) {
                $table->foreign('clinic_id')->references('id')->on('clinics')->onDelete('set null');
            }
            if (!Schema::hasColumn('doctor_attendances', 'approved_by')) {
                $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('doctor_attendances', 'created_by')) {
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            }
            if (!Schema::hasColumn('doctor_attendances', 'updated_by')) {
                $table->foreign('updated_by')->references('id')->on('users')->onDelete('set null');
            }

            // Update unique constraint to include shift
            if (Schema::hasColumn('doctor_attendances', 'shift')) {
                // Ensure there's an index on doctor_id for the foreign key
                if (!Schema::hasIndex('doctor_attendances', 'doctor_attendances_doctor_id_index')) {
                    $table->index('doctor_id');
                }
                $table->dropUnique(['doctor_id', 'date']);
                $table->unique(['doctor_id', 'date', 'shift']);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('doctor_attendances', function (Blueprint $table) {
            if (Schema::hasColumn('doctor_attendances', 'clinic_id')) {
                $table->dropForeign(['clinic_id']);
            }
            if (Schema::hasColumn('doctor_attendances', 'approved_by')) {
                $table->dropForeign(['approved_by']);
            }
            if (Schema::hasColumn('doctor_attendances', 'created_by')) {
                $table->dropForeign(['created_by']);
            }
            if (Schema::hasColumn('doctor_attendances', 'updated_by')) {
                $table->dropForeign(['updated_by']);
            }

            if (Schema::hasColumn('doctor_attendances', 'shift')) {
                $table->dropUnique(['doctor_id', 'date', 'shift']);
            }
            $columnsToDrop = [];
            if (Schema::hasColumn('doctor_attendances', 'shift')) {
                $columnsToDrop[] = 'shift';
            }
            if (Schema::hasColumn('doctor_attendances', 'total_hours')) {
                $columnsToDrop[] = 'total_hours';
            }
            if (Schema::hasColumn('doctor_attendances', 'overtime_hours')) {
                $columnsToDrop[] = 'overtime_hours';
            }
            if (Schema::hasColumn('doctor_attendances', 'clinic_id')) {
                $columnsToDrop[] = 'clinic_id';
            }
            if (Schema::hasColumn('doctor_attendances', 'department')) {
                $columnsToDrop[] = 'department';
            }
            if (Schema::hasColumn('doctor_attendances', 'approved_by')) {
                $columnsToDrop[] = 'approved_by';
            }
            if (Schema::hasColumn('doctor_attendances', 'locked_at')) {
                $columnsToDrop[] = 'locked_at';
            }
            if (Schema::hasColumn('doctor_attendances', 'created_by')) {
                $columnsToDrop[] = 'created_by';
            }
            if (Schema::hasColumn('doctor_attendances', 'updated_by')) {
                $columnsToDrop[] = 'updated_by';
            }
            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }

            if (!Schema::hasColumn('doctor_attendances', 'shift')) {
                $table->unique(['doctor_id', 'date']);
            }
        });
    }
};