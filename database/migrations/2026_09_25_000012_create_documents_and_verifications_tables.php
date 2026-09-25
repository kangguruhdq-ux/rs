<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_code', 60)->unique()->index(); // DOC-APPT-XXXXXX, DOC-INV-XXXXXX
            $table->string('document_type', 50)->index();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->string('title', 200);
            $table->string('file_path')->nullable(); // stored in private disk
            $table->string('checksum', 64)->nullable(); // SHA-256
            $table->enum('status', ['VALID', 'REVOKED'])->default('VALID')->index();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
