<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('patient_number', 50)->unique()->index(); // RM-YYYY-XXXXXX
            $table->string('nik', 20)->unique()->index();
            $table->string('full_name', 150);
            $table->date('date_of_birth');
            $table->enum('gender', ['L', 'P']);
            $table->string('blood_type', 10)->default('UNKNOWN');
            $table->text('address');
            $table->string('phone', 30);
            $table->string('whatsapp', 30)->nullable();
            $table->string('emergency_contact_name', 150)->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            $table->text('allergy_notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('clinic_id')->nullable()->constrained('clinics')->nullOnDelete();
            $table->string('doctor_number', 50)->unique()->index();
            $table->string('full_name', 150);
            $table->string('specialization', 100);
            $table->string('license_number', 100)->unique();
            $table->string('education')->nullable();
            $table->text('biography')->nullable();
            $table->string('photo')->nullable();
            $table->string('status', 30)->default('ACTIVE')->index(); // ACTIVE, INACTIVE, ON_LEAVE
            $table->timestamps();
        });

        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->string('staff_number', 50)->unique()->index();
            $table->string('full_name', 150);
            $table->string('department', 100);
            $table->string('position', 100);
            $table->string('phone', 30)->nullable();
            $table->string('status', 30)->default('ACTIVE')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
        Schema::dropIfExists('doctors');
        Schema::dropIfExists('patients');
    }
};
