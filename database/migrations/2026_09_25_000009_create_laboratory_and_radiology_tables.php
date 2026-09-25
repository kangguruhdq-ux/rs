<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique()->index(); // LAB-YYYYMMDD-XXXX
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained('medical_records')->nullOnDelete();
            $table->text('clinical_notes')->nullable();
            $table->enum('status', [
                'ORDERED',
                'SAMPLE_COLLECTED',
                'PROCESSING',
                'RESULT_READY',
                'VERIFIED',
                'CANCELLED'
            ])->default('ORDERED')->index();
            $table->timestamp('sample_collected_at')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
        });

        Schema::create('lab_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->constrained('lab_orders')->cascadeOnDelete();
            $table->string('test_name', 150);
            $table->decimal('price', 12, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->unique()->constrained('lab_orders')->cascadeOnDelete();
            $table->string('result_code', 50)->unique()->index();
            $table->text('conclusion')->nullable();
            $table->string('attachment_path')->nullable(); // private medical storage
            $table->boolean('is_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('lab_result_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_result_id')->constrained('lab_results')->cascadeOnDelete();
            $table->string('parameter', 100);
            $table->string('result_value', 100);
            $table->string('unit', 50)->nullable();
            $table->string('reference_range', 100)->nullable();
            $table->enum('abnormal_flag', ['NORMAL', 'HIGH', 'LOW', 'CRITICAL'])->default('NORMAL');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('radiology_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 50)->unique()->index(); // RAD-YYYYMMDD-XXXX
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('medical_record_id')->nullable()->constrained('medical_records')->nullOnDelete();
            $table->string('exam_type', 150);
            $table->text('clinical_indication');
            $table->enum('status', [
                'ORDERED',
                'PROCESSING',
                'COMPLETED',
                'CANCELLED'
            ])->default('ORDERED')->index();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
        });

        Schema::create('radiology_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('radiology_order_id')->unique()->constrained('radiology_orders')->cascadeOnDelete();
            $table->text('findings');
            $table->text('impression');
            $table->string('radiologist_name', 150);
            $table->string('file_path')->nullable(); // private medical storage
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('radiology_results');
        Schema::dropIfExists('radiology_orders');
        Schema::dropIfExists('lab_result_items');
        Schema::dropIfExists('lab_results');
        Schema::dropIfExists('lab_order_items');
        Schema::dropIfExists('lab_orders');
    }
};
