<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->string('record_number', 50)->unique()->index(); // MR-YYYYMMDD-XXXX
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->date('visit_date')->index();
            $table->text('chief_complaint');
            $table->json('vital_signs')->nullable(); // blood_pressure, heart_rate, temperature, weight, respiratory_rate
            $table->text('physical_examination')->nullable();
            $table->text('diagnosis');
            $table->text('treatment')->nullable();
            $table->text('notes')->nullable();
            $table->date('follow_up_date')->nullable();
            $table->boolean('is_amended')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['patient_id', 'visit_date']);
        });

        Schema::create('medical_record_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medical_record_id')->constrained('medical_records')->cascadeOnDelete();
            $table->integer('version_number')->default(1);
            $table->foreignId('amended_by')->constrained('users')->cascadeOnDelete();
            $table->text('amendment_reason');
            $table->json('previous_data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medical_record_versions');
        Schema::dropIfExists('medical_records');
    }
};
