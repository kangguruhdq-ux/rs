<?php

namespace Database\Seeders;

use App\Models\McuPackage;
use Illuminate\Database\Seeder;

class McuPackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Paket MCU Silver (Skrining Dasar)',
                'slug' => 'paket-mcu-silver',
                'category' => 'Umum',
                'price' => 450000,
                'description' => 'Pemeriksaan kesehatan dasar untuk mendeteksi dini faktor risiko penyakit umum dan evaluasi kondisi vital tubuh.',
                'features' => [
                    'Pemeriksaan Fisik oleh Dokter Umum',
                    'Hematologi Lengkap (Darah Rutin)',
                    'Urine Lengkap (Urinalisis)',
                    'Glukosa Darah Puasa (Gula Darah)',
                    'Rontgen Dada (Thorax Foto)',
                    'Rekam Jantung (Elektrokardiografi / EKG)',
                    'Laporan & Resume Medis Resmi',
                ],
                'target_audience' => 'Remaja & Dewasa Muda',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Paket MCU Gold (Komprehensif Eksekutif)',
                'slug' => 'paket-mcu-gold',
                'category' => 'Eksekutif',
                'price' => 1250000,
                'description' => 'Evaluasi kesehatan menyeluruh untuk profesional dan individu aktif guna mencegah gangguan kardiovaskular, metabolik, dan fungsi organ.',
                'features' => [
                    'Konsultasi Dokter Spesialis Penyakit Dalam',
                    'Pemeriksaan Fisik Lengkap & Tekanan Darah',
                    'Hematologi Lengkap & Laju Endap Darah',
                    'Profil Lipid (Kolesterol Total, HDL, LDL, Trigliserida)',
                    'Fungsi Ginjal (Ureum, Kreatinin, Asam Urat)',
                    'Fungsi Hati (SGOT, SGPT)',
                    'Glukosa Puasa & HbA1c',
                    'Rontgen Thorax Digital',
                    'EKG 12 Lead dengan Interpretasi Spesialis',
                    'Pemeriksaan Mata (Visus & Buta Warna)',
                    'Makan Pagi / Snack Sehat Pasca Puasa',
                ],
                'target_audience' => 'Profesional & Usia > 30 Tahun',
                'is_popular' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Paket Kardiovaskular Jantung & Stroke',
                'slug' => 'paket-kardiovaskular-jantung-stroke',
                'category' => 'Jantung',
                'price' => 2850000,
                'description' => 'Skrining mendalam fungsi pompa jantung, plak pembuluh darah koroner, dan pencegahan risiko serangan jantung serta stroke.',
                'features' => [
                    'Konsultasi Spesialis Jantung & Pembuluh Darah (Sp.JP)',
                    'Echocardiography (USG Jantung 4D)',
                    'Treadmill Stress Test (Uji Latih Jantung Beban)',
                    'USG Karotis (Deteksi Aliran Darah Otak)',
                    'Profil Lipid Lengkap & Rasio Aterogenik',
                    'Fungsi Ginjal, Elektrolit & Gula Darah',
                    'Rontgen Dada Digital',
                    'Konsultasi Ahli Gizi Klinik',
                ],
                'target_audience' => 'Pria/Wanita Berisiko Kardiovaskular',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Paket Skrining Pra-Nikah (Premarital)',
                'slug' => 'paket-skrining-pra-nikah',
                'category' => 'Pra-Nikah',
                'price' => 980000,
                'description' => 'Pemeriksaan terpadu untuk calon mempelai guna memastikan kesiapan fisik, deteksi dini kelainan genetik, dan penyakit menular seksual.',
                'features' => [
                    'Pemeriksaan Fisik Calon Pengantin',
                    'Golongan Darah & Rhesus',
                    'Hematologi Lengkap (Skrining Thalasemia)',
                    'Hepatitis B Surface Antigen (HBsAg)',
                    'Anti-HIV Screening',
                    'VDRL / TPHA (Sifilis)',
                    'Urine Lengkap',
                    'Konseling Kesehatan Reproduksi & Pra-Konsepsi',
                ],
                'target_audience' => 'Calon Pasangan Menikah',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Paket Kesehatan Wanita (Well-Woman Screening)',
                'slug' => 'paket-kesehatan-wanita',
                'category' => 'Wanita',
                'price' => 1100000,
                'description' => 'Pemeriksaan proteksi kesehatan organ reproduksi wanita dan deteksi dini kanker serviks serta kanker payudara.',
                'features' => [
                    'Konsultasi Spesialis Kebidanan & Kandungan (Sp.OG)',
                    'Liquid-Based Pap Smear (Skrining Kanker Serviks)',
                    'USG Mammae / Payudara Digital',
                    'USG Kandungan / Transvaginal (bila diindikasikan)',
                    'Darah Rutin & Urinalisis',
                    'Edukasi Sadari (Pemeriksaan Payudara Mandiri)',
                ],
                'target_audience' => 'Wanita Usia Produktif & Menikah',
                'is_popular' => false,
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($packages as $pkg) {
            McuPackage::updateOrCreate(['slug' => $pkg['slug']], $pkg);
        }
    }
}
