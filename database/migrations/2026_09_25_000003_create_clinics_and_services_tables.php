<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clinics', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('slug', 100)->unique();
            $table->string('code', 20)->unique();
            $table->string('queue_prefix', 10)->default('A');
            $table->text('description')->nullable();
            $table->string('location', 100)->nullable();
            $table->integer('consultation_duration')->default(15); // minutes
            $table->boolean('is_active')->default(true)->index();
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });

        Schema::create('hospital_services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('slug', 150)->unique();
            $table->string('category', 50)->default('Pelayanan Medis');
            $table->text('description');
            $table->string('icon')->nullable();
            $table->string('image')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('hospital_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->string('photo')->nullable();
            $table->string('location', 100)->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_facilities');
        Schema::dropIfExists('hospital_services');
        Schema::dropIfExists('clinics');
    }
};
