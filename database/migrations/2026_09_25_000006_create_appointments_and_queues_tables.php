<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 50)->unique()->index(); // e.g. APPT-20260925-000123
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('clinic_id')->constrained('clinics')->cascadeOnDelete();
            $table->foreignId('doctor_schedule_id')->nullable()->constrained('doctor_schedules')->nullOnDelete();
            $table->date('appointment_date')->index();
            $table->time('appointment_time');
            // Hard DB-level anti double booking: holds "DOC_{doctor_id}_{date}_{time}" when active, NULL when cancelled
            $table->string('slot_lock_key', 120)->nullable()->unique();
            $table->string('queue_number', 20)->index(); // e.g. A-001
            $table->integer('queue_index')->default(1);
            $table->text('complaint');
            $table->enum('status', [
                'PENDING',
                'CONFIRMED',
                'CHECKED_IN',
                'IN_CONSULTATION',
                'COMPLETED',
                'CANCELLED',
                'NO_SHOW',
                'REJECTED'
            ])->default('CONFIRMED')->index();
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('cancellation_reason')->nullable();
            $table->foreignId('cancelled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'appointment_date']);
            $table->index(['doctor_id', 'appointment_date']);
            $table->index(['clinic_id', 'appointment_date']);
        });

        Schema::create('appointment_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->string('from_status', 30)->nullable();
            $table->string('to_status', 30);
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['appointment_id', 'created_at']);
        });

        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('appointment_id')->unique()->constrained('appointments')->cascadeOnDelete();
            $table->foreignId('clinic_id')->constrained('clinics')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->date('queue_date')->index();
            $table->string('queue_number', 20);
            $table->integer('sequence')->default(1);
            // Unique lock for sequence per clinic per date
            $table->string('queue_lock_key', 100)->nullable()->unique();
            $table->enum('status', [
                'WAITING',
                'CALLED',
                'SERVING',
                'COMPLETED',
                'SKIPPED',
                'CANCELLED'
            ])->default('WAITING')->index();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('served_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['clinic_id', 'queue_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
        Schema::dropIfExists('appointment_status_histories');
        Schema::dropIfExists('appointments');
    }
};
