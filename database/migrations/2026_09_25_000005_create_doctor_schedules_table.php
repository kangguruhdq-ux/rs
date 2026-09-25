<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('clinic_id')->constrained('clinics')->cascadeOnDelete();
            $table->tinyInteger('day_of_week')->comment('0=Minggu, 1=Senin, ..., 6=Sabtu')->index();
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('consultation_duration')->default(15); // in minutes
            $table->integer('quota')->default(30);
            $table->string('status', 20)->default('ACTIVE')->index(); // ACTIVE, INACTIVE
            $table->timestamps();

            // Prevent duplicate overlapping base schedule for same doctor on same clinic/day
            $table->index(['doctor_id', 'clinic_id', 'day_of_week']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_schedules');
    }
};
