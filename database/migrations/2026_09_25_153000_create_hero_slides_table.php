<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hero_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('tag')->nullable();
            $table->string('badge')->nullable();
            $table->text('description')->nullable();
            $table->string('image');
            $table->string('button_text')->nullable();
            $table->string('button_url')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Seed initial 4 clinical slides
        DB::table('hero_slides')->insert([
            [
                'title' => 'Pelayanan Penuh Kasih & Kesembuhan Pasien',
                'tag' => 'Perawat & Suster Siaga 24 Jam',
                'badge' => 'Asuhan Keperawatan & Paramedis Berdedikasi',
                'description' => 'Tenaga perawat dan suster bersertifikasi siap mendampingi proses perawatan Anda dengan empati, keramahan, dan standar keselamatan pasien internasional.',
                'image' => 'images/hero-nurse.jpg',
                'button_text' => 'Pendaftaran Pasien Online',
                'button_url' => '/patient/appointments/create',
                'sort_order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Keahlian Medis & Akurasi Diagnostik Modern',
                'tag' => 'Konsultasi Spesialis Paripurna',
                'badge' => 'Tim Dokter Spesialis & Sub-Spesialis Ahli',
                'description' => 'Didukung puluhan dokter spesialis berpengalaman di bidang Penyakit Dalam, Jantung, Anak, Bedah, dan Saraf dengan komitmen pemulihan paripurna.',
                'image' => 'images/hero-doctors.jpg',
                'button_text' => 'Jadwal Dokter Spesialis',
                'button_url' => '/doctors/schedules',
                'sort_order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Teknologi Penyelamatan Nyawa Terdepan',
                'tag' => 'Peralatan Medis Mutakhir',
                'badge' => 'Fasilitas Bedah Steril & Cath Lab 24 Jam',
                'description' => 'Kamar operasi berstandar HEPA filter laminar air flow, laboratorium kateterisasi jantung (Cath Lab), dan unit perawatan intensif (ICU/ICCU) steril.',
                'image' => 'images/hero-operation.jpg',
                'button_text' => 'Fasilitas & Penunjang Medis',
                'button_url' => '/facilities',
                'sort_order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Respon Medis Darurat Siaga Tanpa Penundaan',
                'tag' => 'IGD & Trauma Center 24 Jam',
                'badge' => 'Instalasi Gawat Darurat & Trauma Center 24 Jam',
                'description' => 'Akses ambulans cepat, triase darurat terpadu, dan tim medis tanggap darurat 24 jam non-stop mengutamakan keselamatan jiwa pasien.',
                'image' => 'images/hero-hospital-building.jpg',
                'button_text' => 'Hotline IGD 24 Jam',
                'button_url' => 'tel:(021) 555-0119',
                'sort_order' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('hero_slides');
    }
};
