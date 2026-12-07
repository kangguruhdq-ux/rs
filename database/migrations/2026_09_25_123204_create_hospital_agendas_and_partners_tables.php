<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Hospital Agendas & Events Table (Bethesda Feature: Agenda & Kegiatan)
        Schema::create('hospital_agendas', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 100)->default('Umum'); // Donor Darah, Seminar Medis, Senam Sehat, Pelatihan BTCLS
            $table->date('event_date');
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();
            $table->string('location', 200)->default('Auditorium Lantai 3 NEOS HOSPITAL');
            $table->string('speaker', 200)->nullable();
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->integer('quota')->nullable()->default(50);
            $table->string('registration_url', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        // 2. Insurance Partners Table (Bethesda Feature: Partner Kami / Asuransi Rekanan)
        Schema::create('insurance_partners', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('type', 50)->default('ASURANSI'); // BPJS, ASURANSI, KORPORASI
            $table->string('logo')->nullable();
            $table->string('contact_number', 50)->nullable();
            $table->string('claim_system', 50)->default('Cashless'); // Cashless, Reimbursement
            $table->text('description')->nullable();
            $table->string('website', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insurance_partners');
        Schema::dropIfExists('hospital_agendas');
    }
};
