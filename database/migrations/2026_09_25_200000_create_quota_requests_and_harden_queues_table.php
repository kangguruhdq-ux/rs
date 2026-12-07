<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Quota Requests Table
        if (! Schema::hasTable('quota_requests')) {
            Schema::create('quota_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('doctor_schedule_id')->constrained('doctor_schedules')->cascadeOnDelete();
                $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
                $table->foreignId('clinic_id')->constrained('clinics')->cascadeOnDelete();
                $table->date('request_date');
                $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('rejected_at')->nullable();
                $table->string('rejection_reason')->nullable();
                $table->string('reason');
                $table->unsignedInteger('old_quota');
                $table->unsignedInteger('additional_quota');
                $table->unsignedInteger('new_quota');
                $table->string('status', 30)->default('PENDING'); // PENDING, APPROVED, REJECTED, CANCELLED
                $table->timestamps();

                $table->index(['doctor_id', 'request_date', 'status']);
            });
        }

        // 2. Queues Priority & No-Show Enhancement
        Schema::table('queues', function (Blueprint $table) {
            if (! Schema::hasColumn('queues', 'priority_type')) {
                $table->string('priority_type', 50)->nullable()->after('status');
                $table->string('priority_reason')->nullable()->after('priority_type');
                $table->foreignId('priority_authorized_by')->nullable()->after('priority_reason')->constrained('users')->nullOnDelete();
                $table->timestamp('priority_authorized_at')->nullable()->after('priority_authorized_by');
            }
        });

        // 3. Payments Refund Traceability Enhancement
        Schema::table('payments', function (Blueprint $table) {
            if (! Schema::hasColumn('payments', 'refund_amount')) {
                $table->decimal('refund_amount', 12, 2)->default(0)->after('amount');
                $table->string('refund_reason')->nullable()->after('refund_amount');
                $table->foreignId('refunded_by')->nullable()->after('refund_reason')->constrained('users')->nullOnDelete();
                $table->timestamp('refunded_at')->nullable()->after('refunded_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('refunded_by');
            $table->dropColumn(['refund_amount', 'refund_reason', 'refunded_at']);
        });

        Schema::table('queues', function (Blueprint $table) {
            $table->dropConstrainedForeignId('priority_authorized_by');
            $table->dropColumn(['priority_type', 'priority_reason', 'priority_authorized_at']);
        });

        Schema::dropIfExists('quota_requests');
    }
};
