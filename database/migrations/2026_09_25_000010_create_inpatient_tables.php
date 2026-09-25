<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->enum('gender_policy', ['ALL', 'MALE', 'FEMALE'])->default('ALL');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ward_id')->constrained('wards')->cascadeOnDelete();
            $table->string('room_number', 50);
            $table->enum('room_class', ['VVIP', 'VIP', 'KELAS_1', 'KELAS_2', 'KELAS_3', 'ICU'])->default('KELAS_1');
            $table->decimal('price_per_day', 12, 2)->default(0);
            $table->timestamps();

            $table->unique(['ward_id', 'room_number']);
        });

        Schema::create('beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('rooms')->cascadeOnDelete();
            $table->string('bed_number', 50);
            $table->enum('status', ['AVAILABLE', 'OCCUPIED', 'RESERVED', 'MAINTENANCE'])->default('AVAILABLE')->index();
            $table->timestamps();

            $table->unique(['room_id', 'bed_number']);
        });

        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('admission_number', 50)->unique()->index(); // ADM-YYYYMMDD-XXXX
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('bed_id')->constrained('beds')->cascadeOnDelete();
            // Database-level anti double bed occupancy: holds "BED_{bed_id}" while ACTIVE, NULL when discharged
            $table->string('active_bed_lock', 50)->nullable()->unique();
            $table->dateTime('admission_date');
            $table->dateTime('discharge_date')->nullable();
            $table->text('diagnosis_initial');
            $table->text('diagnosis_discharge')->nullable();
            $table->enum('status', ['ACTIVE', 'DISCHARGED', 'TRANSFERRED', 'CANCELLED'])->default('ACTIVE')->index();
            $table->foreignId('discharged_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
        Schema::dropIfExists('beds');
        Schema::dropIfExists('rooms');
        Schema::dropIfExists('wards');
    }
};
