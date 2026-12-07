<?php

namespace Database\Seeders;

use App\Models\HospitalAgenda;
use App\Models\InsurancePartner;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HospitalAgendaAndPartnerSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Agendas / Events (Bethesda style)
        $agendas = [
            [
                'title' => 'Aksi Donor Darah Rutin NEOS HOSPITAL Bersama PMI DKI Jakarta',
                'category' => 'Bakti Sosial & Donor Darah',
                'event_date' => Carbon::now()->addDays(5)->toDateString(),
                'time_start' => '08:30:00',
                'time_end' => '12:30:00',
                'location' => 'Lobi Utama Gedung Rawat Jalan Lantai 1',
                'speaker' => 'dr. Nadia Paramita, Sp.PK & Tim UTD PMI',
                'description' => 'Kegiatan donor darah sukarela terbuka untuk umum dan staf rumah sakit. Membantu ketersediaan kantong darah medis bagi pasien kritis dan bedah darurat. Tersedia bingkisan nutrisi dan cek kesehatan gratis (tensi, Hb, golongan darah).',
                'quota' => 150,
                'registration_url' => 'https://wa.me/6281234567890?text=Halo+Panitia+Donor+Darah+NEOS+HOSPITAL%2C+saya+ingin+mendaftar+donor+darah.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Pelatihan Basic Trauma & Cardiac Life Support (BTCLS) Tenaga Medis Angkatan IV',
                'category' => 'Pelatihan Medis & Sertifikasi',
                'event_date' => Carbon::now()->addDays(12)->toDateString(),
                'time_start' => '08:00:00',
                'time_end' => '16:00:00',
                'location' => 'Auditorium Lantai 3 NEOS HOSPITAL',
                'speaker' => 'dr. Hendrik Hartono, Sp.An-TI, KIC & Tim Instruktur Gawat Darurat',
                'description' => 'Pelatihan intensif penanganan kegawatdaruratan trauma dan henti jantung bersertifikasi Kemenkes. Praktik langsung airway management, defibrilasi AED, intubasi, dan triage bencana massal.',
                'quota' => 40,
                'registration_url' => 'https://wa.me/6281234567890?text=Halo+Admin+Diklat%2C+saya+ingin+konfirmasi+pendaftaran+pelatihan+BTCLS.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Seminar Awam & Skrining Jantung: Deteksi Dini Gejala Penyakit Jantung Koroner',
                'category' => 'Seminar Kesehatan',
                'event_date' => Carbon::now()->addDays(18)->toDateString(),
                'time_start' => '09:00:00',
                'time_end' => '12:00:00',
                'location' => 'Ruang Edukasi Medis Lantai 2',
                'speaker' => 'dr. Budi Santoso, Sp.JP, FIHA (Spesialis Jantung & Pembuluh Darah)',
                'description' => 'Pahami tanda bahaya nyeri dada khas serangan jantung, faktor risiko hipertensi & diabetes, serta teknologi terkini pemasangan ring jantung (Kateterisasi / Cath Lab). Dapatkan voucher diskon MCU Jantung sebesar 20%.',
                'quota' => 80,
                'registration_url' => 'https://wa.me/6281234567890?text=Halo+NEOS+HOSPITAL%2C+saya+ingin+daftar+seminar+jantung.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Senam Sehat Diabetes & Konseling Pola Makan Sehat Bersama Ahli Gizi',
                'category' => 'Senam Sehat & Komunitas',
                'event_date' => Carbon::now()->addDays(24)->toDateString(),
                'time_start' => '06:30:00',
                'time_end' => '09:30:00',
                'location' => 'Halaman Parkir Timur NEOS HOSPITAL',
                'speaker' => 'dr. Siti Rahma, Sp.PD & Nurlita Sari, S.Gz, RD',
                'description' => 'Senam kaki diabetes bersama komunitas Persadia, pemeriksaan gula darah sewaktu gratis, dan sesi konsultasi gizi pencegahan hiperglikemia bersama dietisien berpengalaman.',
                'quota' => 100,
                'registration_url' => 'https://wa.me/6281234567890?text=Halo+NEOS+HOSPITAL%2C+saya+ingin+ikut+senam+diabetes.',
                'sort_order' => 4,
            ],
        ];

        foreach ($agendas as $a) {
            HospitalAgenda::updateOrCreate(
                ['title' => $a['title']],
                array_merge($a, [
                    'slug' => Str::slug($a['title']),
                    'is_active' => true,
                ])
            );
        }

        // 2. Insurance Partners (BPJS & Major Providers)
        $partners = [
            [
                'name' => 'BPJS Kesehatan',
                'type' => 'BPJS',
                'contact_number' => '165',
                'claim_system' => 'Cashless (Sistem SEP Online)',
                'description' => 'Melayani seluruh peserta JKN-KIS (PBI & Non-PBI) untuk Rawat Jalan Poliklinik Spesialis, Rawat Inap, IGD 24 Jam, dan Operasi Terencana sesuai sistem rujukan berjenjang.',
                'website' => 'https://bpjs-kesehatan.go.id',
                'sort_order' => 1,
            ],
            [
                'name' => 'BPJS Ketenagakerjaan',
                'type' => 'BPJS',
                'contact_number' => '175',
                'claim_system' => 'Cashless (Pusat Layanan Kecelakaan Kerja - PLKK)',
                'description' => 'Pusat rujukan penanganan trauma kecelakaan kerja dan penyakit akibat kerja (PAK) dengan proteksi biaya penuh dari BPJS TK.',
                'website' => 'https://bpjsketenagakerjaan.go.id',
                'sort_order' => 2,
            ],
            [
                'name' => 'AdMedika (Third Party Administrator)',
                'type' => 'ASURANSI',
                'contact_number' => '021-500711',
                'claim_system' => 'Cashless / Swipe Card & Digital App',
                'description' => 'Jaringan TPA terbesar yang mencakup lebih dari 50 perusahaan asuransi rekanan (Sinarmas, Mandiri Inhealth, Avrist, Manulife, Zurich, dll).',
                'website' => 'https://admedika.co.id',
                'sort_order' => 3,
            ],
            [
                'name' => 'Prudential Life Assurance (PRUPrime Healthcare)',
                'type' => 'ASURANSI',
                'contact_number' => '1500085',
                'claim_system' => 'Cashless (PRUHospital Friends Counter)',
                'description' => 'Fasilitas penjaminan klaim rawat inap dan rawat jalan bedah one-day care dengan layanan prioritas counter Prudential di lobi rumah sakit.',
                'website' => 'https://prudential.co.id',
                'sort_order' => 4,
            ],
            [
                'name' => 'Mandiri Inhealth',
                'type' => 'ASURANSI',
                'contact_number' => '14072',
                'claim_system' => 'Cashless (Inhealth Lounge)',
                'description' => 'Melayani peserta Inhealth Silver, Gold, Platinum, dan Diamond untuk rawat jalan poli dan kamar VIP.',
                'website' => 'https://mandiriinhealth.co.id',
                'sort_order' => 5,
            ],
            [
                'name' => 'Allianz Indonesia',
                'type' => 'ASURANSI',
                'contact_number' => '1500136',
                'claim_system' => 'Cashless / Allianz e-Card',
                'description' => 'Proteksi komprehensif bagi pemegang polis rawat inap dan kritis dengan proses otorisasi cepat 24 jam.',
                'website' => 'https://allianz.co.id',
                'sort_order' => 6,
            ],
            [
                'name' => 'Sinarmas MSIG Life',
                'type' => 'ASURANSI',
                'contact_number' => '021-50609999',
                'claim_system' => 'Cashless & Reimbursement Prioritas',
                'description' => 'Kerjasama resmi penjaminan biaya medis tindakan rawat jalan, rawat inap, ICU, dan farmasi.',
                'website' => 'https://sinarmasmsiglife.co.id',
                'sort_order' => 7,
            ],
            [
                'name' => 'Astra Life (AVA i-Care & Group Insurance)',
                'type' => 'KORPORASI',
                'contact_number' => '1500282',
                'claim_system' => 'Cashless',
                'description' => 'Penjaminan kesehatan karyawan korporasi Astra Group dan asuransi perorangan.',
                'website' => 'https://astralife.co.id',
                'sort_order' => 8,
            ],
        ];

        foreach ($partners as $p) {
            InsurancePartner::updateOrCreate(
                ['name' => $p['name']],
                array_merge($p, ['is_active' => true])
            );
        }
    }
}
