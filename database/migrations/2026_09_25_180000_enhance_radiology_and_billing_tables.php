<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('radiology_orders', function (Blueprint $table) {
            $table->string('status', 50)->default('ORDERED')->change();
            if (!Schema::hasColumn('radiology_orders', 'scheduled_at')) {
                $table->dateTime('scheduled_at')->nullable()->after('status');
            }
            if (!Schema::hasColumn('radiology_orders', 'checked_in_at')) {
                $table->dateTime('checked_in_at')->nullable()->after('scheduled_at');
            }
            if (!Schema::hasColumn('radiology_orders', 'in_progress_at')) {
                $table->dateTime('in_progress_at')->nullable()->after('checked_in_at');
            }
            if (!Schema::hasColumn('radiology_orders', 'completed_at')) {
                $table->dateTime('completed_at')->nullable()->after('in_progress_at');
            }
            if (!Schema::hasColumn('radiology_orders', 'priority')) {
                $table->string('priority', 20)->default('ROUTINE')->after('exam_type');
            }
        });

        Schema::table('radiology_results', function (Blueprint $table) {
            if (!Schema::hasColumn('radiology_results', 'is_verified')) {
                $table->boolean('is_verified')->default(false)->after('file_path');
            }
            if (!Schema::hasColumn('radiology_results', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete()->after('is_verified');
            }
            if (!Schema::hasColumn('radiology_results', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (!Schema::hasColumn('radiology_results', 'is_amended')) {
                $table->boolean('is_amended')->default(false)->after('verified_at');
            }
            if (!Schema::hasColumn('radiology_results', 'amendment_reason')) {
                $table->text('amendment_reason')->nullable()->after('is_amended');
            }
            if (!Schema::hasColumn('radiology_results', 'original_findings')) {
                $table->text('original_findings')->nullable()->after('amendment_reason');
            }
            if (!Schema::hasColumn('radiology_results', 'original_impression')) {
                $table->text('original_impression')->nullable()->after('original_findings');
            }
        });

        Schema::table('payments', function (Blueprint $table) {
            if (!Schema::hasColumn('payments', 'receipt_number')) {
                $table->string('receipt_number', 50)->nullable()->unique()->after('payment_number');
            }
            if (!Schema::hasColumn('payments', 'idempotency_key')) {
                $table->string('idempotency_key', 100)->nullable()->unique()->after('transaction_id');
            }
            if (!Schema::hasColumn('payments', 'notes')) {
                $table->text('notes')->nullable()->after('payload');
            }
        });
    }

    public function down(): void
    {
        Schema::table('radiology_orders', function (Blueprint $table) {
            $table->dropColumn(['scheduled_at', 'checked_in_at', 'in_progress_at', 'completed_at', 'priority']);
        });

        Schema::table('radiology_results', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['is_verified', 'verified_by', 'verified_at', 'is_amended', 'amendment_reason', 'original_findings', 'original_impression']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn(['receipt_number', 'idempotency_key', 'notes']);
        });
    }
};
