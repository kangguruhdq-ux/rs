<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 50)->unique()->index();
            $table->string('name', 150);
            $table->string('category', 100)->default('Umum')->index();
            $table->string('unit', 50)->default('Tablet');
            $table->decimal('price', 12, 2)->default(0);
            $table->integer('stock')->default(0);
            $table->integer('minimum_stock')->default(10);
            $table->string('batch_number', 50)->nullable();
            $table->date('expiry_date')->nullable()->index();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('medicine_stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->enum('type', ['RECEIVE', 'DISPENSE', 'RETURN', 'DAMAGE', 'EXPIRED', 'ADJUSTMENT'])->index();
            $table->integer('before_stock');
            $table->integer('quantity'); // positive for addition, negative for deduction
            $table->integer('after_stock');
            $table->string('reference_number', 100)->nullable()->index();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->index(['medicine_id', 'created_at']);
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('prescription_number', 50)->unique()->index(); // RX-YYYYMMDD-XXXX
            $table->foreignId('medical_record_id')->nullable()->constrained('medical_records')->nullOnDelete();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('doctors')->cascadeOnDelete();
            $table->foreignId('dispensed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', [
                'PENDING',
                'PROCESSING',
                'READY',
                'DISPENSED',
                'CANCELLED'
            ])->default('PENDING')->index();
            $table->text('notes')->nullable();
            $table->timestamp('dispensed_at')->nullable();
            $table->timestamps();

            $table->index(['patient_id', 'status']);
        });

        Schema::create('prescription_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('prescription_id')->constrained('prescriptions')->cascadeOnDelete();
            $table->foreignId('medicine_id')->constrained('medicines')->cascadeOnDelete();
            $table->string('dosage', 100);
            $table->string('frequency', 100);
            $table->string('duration', 50);
            $table->string('instruction')->nullable();
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2)->default(0);
            $table->decimal('total_price', 12, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescription_items');
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('medicine_stock_movements');
        Schema::dropIfExists('medicines');
    }
};
