<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\HospitalFacility;
use App\Models\HospitalService;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Patient;
use App\Models\Permission;
use App\Models\Role;
use App\Models\Room;
use App\Models\Setting;
use App\Models\Staff;
use App\Models\User;
use App\Models\Ward;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSettings();
        $this->seedRolesAndPermissions();
        $this->seedClinicsAndServices();
        $this->seedUsersAndPersonnel();
        $this->seedMedicines();
        $this->seedInpatient();
        $this->seedArticles();
        $this->seedMcuPackages();
    }

    private function seedSettings(): void
    {
        $settings = [
            ['hospital_name', 'NEOS HOSPITAL', 'branding', 'string'],
            ['hospital_tagline', 'Pelayanan Kesehatan Terpercaya, Modern, dan Berkeadaban', 'branding', 'string'],
            ['hospital_description', 'Rumah sakit rujukan terpercaya dengan fasilitas medis modern dan tenaga kesehatan profesional berdedikasi tinggi.', 'branding', 'text'],
            ['hospital_logo', null, 'branding', 'image'],
            ['hospital_favicon', null, 'branding', 'image'],
            ['primary_color', '#0d9488', 'branding', 'string'], // Medical Teal
            ['hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta Pusat, DKI Jakarta 10110', 'contact', 'text'],
            ['hospital_phone', '(021) 555-0199', 'contact', 'string'],
            ['hospital_whatsapp', '+6281234567890', 'contact', 'string'],
            ['hospital_email', 'info@neoshospital.com', 'contact', 'string'],
            ['emergency_phone', '(021) 555-0119', 'emergency', 'string'],
            ['emergency_whatsapp', '+628119119119', 'emergency', 'string'],
            ['emergency_location_note', 'Gedung Gawat Darurat (IGD) - Akses Langsung Pintu Timur 24 Jam', 'emergency', 'text'],
            ['google_maps_url', 'https://maps.google.com/?q=Jakarta', 'contact', 'string'],
            ['operating_hours', 'Senin - Minggu: 24 Jam (IGD & Rawat Inap) | Poliklinik: 08:00 - 20:00 WIB', 'general', 'string'],
            ['allow_patient_checkin', '1', 'operational', 'boolean'],
            ['default_consultation_fee', '150000', 'billing', 'string'],
        ];

        foreach ($settings as [$key, $val, $grp, $typ]) {
            Setting::set($key, $val, $grp, $typ);
        }
    }

    private function seedRolesAndPermissions(): void
    {
        $roles = [
            ['Super Admin', User::ROLE_SUPER_ADMIN, 'Pemegang hak akses sistem tertinggi', true],
            ['Admin', User::ROLE_ADMIN, 'Administrator sistem dan manajemen data operasional', true],
            ['Dokter', User::ROLE_DOCTOR, 'Tenaga medis dokter pemeriksa', true],
            ['Perawat', User::ROLE_NURSE, 'Tenaga medis keperawatan dan triage', true],
            ['Petugas Registrasi', User::ROLE_REGISTRATION, 'Petugas loket pendaftaran dan antrean pasien', true],
            ['Petugas Farmasi', User::ROLE_PHARMACY, 'Petugas apotek dan pengelolaan obat', true],
            ['Petugas Laboratorium', User::ROLE_LABORATORY, 'Petugas analis laboratorium', true],
            ['Petugas Radiologi', User::ROLE_RADIOLOGY, 'Petugas radiologi dan diagnostik imaging', true],
            ['Petugas Kasir', User::ROLE_CASHIER, 'Petugas kasir dan pembayaran loket', true],
            ['Pasien', User::ROLE_PATIENT, 'Pengguna publik / pasien terdaftar', true],
        ];

        $roleModels = [];
        foreach ($roles as [$name, $slug, $desc, $isSys]) {
            $roleModels[$slug] = Role::updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'description' => $desc, 'is_system' => $isSys]
            );
        }

        $permissions = [
            // Patients
            ['Lihat Data Pasien', 'patients.view', 'patients', 'Melihat direktori pasien'],
            ['Tambah Pasien', 'patients.create', 'patients', 'Mendaftarkan pasien baru'],
            ['Ubah Data Pasien', 'patients.update', 'patients', 'Memperbarui profil pasien'],

            // Appointments
            ['Lihat Janji Temu', 'appointments.view', 'appointments', 'Melihat daftar appointment'],
            ['Buat Janji Temu', 'appointments.create', 'appointments', 'Membuat janji temu baru'],
            ['Ubah Janji Temu', 'appointments.update', 'appointments', 'Mengubah status janji temu'],
            ['Batalkan Janji Temu', 'appointments.cancel', 'appointments', 'Membatalkan janji temu'],

            // Queues
            ['Kelola Antrean', 'queues.manage', 'queues', 'Memanggil, skip, dan menyelesaikan antrean'],

            // Medical Records
            ['Lihat Rekam Medis', 'medical_records.view', 'medical_records', 'Melihat riwayat rekam medis'],
            ['Buat Rekam Medis', 'medical_records.create', 'medical_records', 'Membuat diagnosa dan catatan medis'],
            ['Ubah Rekam Medis', 'medical_records.update', 'medical_records', 'Membuat koreksi/amendemen rekam medis'],

            // Prescriptions
            ['Lihat Resep', 'prescriptions.view', 'prescriptions', 'Melihat resep obat'],
            ['Buat Resep', 'prescriptions.create', 'prescriptions', 'Membuat resep baru oleh dokter'],
            ['Proses Resep', 'prescriptions.dispense', 'prescriptions', 'Menyerahkan dan menyelesaikan obat di farmasi'],

            // Medicines & Pharmacy
            ['Kelola Obat', 'medicines.manage', 'pharmacy', 'CRUD data obat dan stok ledger'],

            // Laboratory
            ['Lihat Lab', 'laboratory.view', 'laboratory', 'Melihat order laboratorium'],
            ['Order Lab', 'laboratory.create', 'laboratory', 'Membuat permintaan uji lab'],
            ['Input Hasil Lab', 'laboratory.update', 'laboratory', 'Mengunggah dan verifikasi hasil lab'],

            // Radiology
            ['Lihat Radiologi', 'radiology.view', 'radiology', 'Melihat order pemeriksaan radiologi'],
            ['Input Hasil Radiologi', 'radiology.update', 'radiology', 'Mengisi ekspertise radiologi dan unggah citra'],
            ['Verifikasi Radiologi', 'radiology.verify', 'radiology', 'Memverifikasi dan mengesahkan hasil radiologi'],

            // Inpatient
            ['Kelola Rawat Inap', 'inpatient.manage', 'inpatient', 'Manajemen bangsal, kamar, bed, dan admission'],

            // Billing & Cashier
            ['Lihat Tagihan', 'billing.view', 'billing', 'Melihat invoice dan pembayaran'],
            ['Kelola Tagihan', 'billing.manage', 'billing', 'Membuat invoice dan mencatat pembayaran'],
            ['Kelola Kasir', 'cashier.manage', 'billing', 'Menerima pembayaran tunai/non-tunai dan cetak kwitansi'],

            // Settings & Master
            ['Kelola Master Data', 'master.manage', 'admin', 'Kelola poli, dokter, jadwal, fasilitas, layanan'],
            ['Kelola Pengguna', 'users.manage', 'admin', 'Manajemen akun staf dan otorisasi'],
            ['Kelola Pengaturan', 'settings.manage', 'admin', 'Manajemen branding dan sistem'],
            ['Backup Sistem', 'backup.manage', 'security', 'Membuat dan memulihkan backup database'],
            ['Lihat Audit Log', 'audit.view', 'security', 'Melihat rekaman aktivitas sistem'],
        ];

        $permissionModels = [];
        foreach ($permissions as [$pName, $pSlug, $pGrp, $pDesc]) {
            $permissionModels[$pSlug] = Permission::updateOrCreate(
                ['slug' => $pSlug],
                ['name' => $pName, 'group' => $pGrp, 'description' => $pDesc]
            );
        }

        // Attach permissions to roles
        // Super Admin gets all
        $roleModels[User::ROLE_SUPER_ADMIN]->permissions()->sync(array_values(array_map(fn($p) => $p->id, $permissionModels)));

        // Admin
        $adminPermSlugs = [
            'patients.view', 'patients.create', 'patients.update',
            'appointments.view', 'appointments.create', 'appointments.update', 'appointments.cancel',
            'queues.manage', 'prescriptions.view', 'medicines.manage', 'laboratory.view',
            'radiology.view', 'radiology.update', 'radiology.verify',
            'inpatient.manage', 'billing.view', 'billing.manage', 'cashier.manage', 'master.manage', 'users.manage', 'settings.manage',
            'backup.manage', 'audit.view'
        ];
        $roleModels[User::ROLE_ADMIN]->permissions()->sync(
            collect($adminPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Doctor
        $doctorPermSlugs = [
            'patients.view', 'appointments.view', 'appointments.update', 'queues.manage',
            'medical_records.view', 'medical_records.create', 'medical_records.update',
            'prescriptions.view', 'prescriptions.create', 'laboratory.view', 'laboratory.create',
            'radiology.view'
        ];
        $roleModels[User::ROLE_DOCTOR]->permissions()->sync(
            collect($doctorPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Nurse
        $nursePermSlugs = [
            'patients.view', 'appointments.view', 'queues.manage', 'medical_records.view',
            'inpatient.manage'
        ];
        $roleModels[User::ROLE_NURSE]->permissions()->sync(
            collect($nursePermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Registration
        $regPermSlugs = [
            'patients.view', 'patients.create', 'patients.update',
            'appointments.view', 'appointments.create', 'appointments.update', 'appointments.cancel',
            'queues.manage', 'billing.view'
        ];
        $roleModels[User::ROLE_REGISTRATION]->permissions()->sync(
            collect($regPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Pharmacy
        $pharmacyPermSlugs = [
            'prescriptions.view', 'prescriptions.dispense', 'medicines.manage'
        ];
        $roleModels[User::ROLE_PHARMACY]->permissions()->sync(
            collect($pharmacyPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Laboratory
        $labPermSlugs = [
            'laboratory.view', 'laboratory.update'
        ];
        $roleModels[User::ROLE_LABORATORY]->permissions()->sync(
            collect($labPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Radiology
        $radPermSlugs = [
            'radiology.view', 'radiology.update', 'radiology.verify'
        ];
        $roleModels[User::ROLE_RADIOLOGY]->permissions()->sync(
            collect($radPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Cashier
        $cashierPermSlugs = [
            'billing.view', 'billing.manage', 'cashier.manage'
        ];
        $roleModels[User::ROLE_CASHIER]->permissions()->sync(
            collect($cashierPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );

        // Patient
        $patientPermSlugs = [
            'appointments.view', 'appointments.create', 'appointments.cancel',
            'medical_records.view', 'prescriptions.view', 'laboratory.view', 'radiology.view', 'billing.view'
        ];
        $roleModels[User::ROLE_PATIENT]->permissions()->sync(
            collect($patientPermSlugs)->map(fn($s) => $permissionModels[$s]->id ?? null)->filter()->all()
        );
    }

    private function seedClinicsAndServices(): void
    {
        $clinicsData = [
            [
                'name' => 'Poli Umum',
                'slug' => 'poli-umum',
                'code' => 'UMU',
                'queue_prefix' => 'A',
                'description' => 'Pemeriksaan kesehatan dasar, diagnosis awal, dan konsultasi kesehatan keluarga.',
                'location' => 'Gedung A, Lantai 1, Sayap Barat',
                'consultation_duration' => 15,
                'is_active' => true,
            ],
            [
                'name' => 'Poli Penyakit Dalam',
                'slug' => 'poli-penyakit-dalam',
                'code' => 'INT',
                'queue_prefix' => 'B',
                'description' => 'Penanganan penyakit organ dalam non-bedah seperti diabetes, hipertensi, gangguan ginjal, dan pencernaan.',
                'location' => 'Gedung A, Lantai 2, Ruang 201-204',
                'consultation_duration' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Poli Anak (Pediatri)',
                'slug' => 'poli-anak',
                'code' => 'ANA',
                'queue_prefix' => 'C',
                'description' => 'Kesehatan anak mulai dari bayi baru lahir hingga remaja, imunisasi rutin, dan pemantauan tumbuh kembang.',
                'location' => 'Gedung B, Lantai 1, Ruang Ramah Anak',
                'consultation_duration' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Poli Jantung & Pembuluh Darah',
                'slug' => 'poli-jantung',
                'code' => 'JAN',
                'queue_prefix' => 'D',
                'description' => 'Diagnostik dan penanganan kardiovaskular komprehensif didukung fasilitas EKG, Echocardiography, dan Treadmill test.',
                'location' => 'Gedung A, Lantai 2, Pusat Jantung Terpadu',
                'consultation_duration' => 25,
                'is_active' => true,
            ],
            [
                'name' => 'Poli Gigi & Mulut',
                'slug' => 'poli-gigi',
                'code' => 'GIG',
                'queue_prefix' => 'E',
                'description' => 'Perawatan konservasi gigi, ortodonti, bedah mulut minor, dan pembersihan karang gigi (scaling).',
                'location' => 'Gedung B, Lantai 2, Ruang Dental',
                'consultation_duration' => 30,
                'is_active' => true,
            ],
            [
                'name' => 'Poli Mata (Oftalmologi)',
                'slug' => 'poli-mata',
                'code' => 'MAT',
                'queue_prefix' => 'F',
                'description' => 'Pemeriksaan refraksi, screening glaukoma, katarak, dan penanganan gangguan penglihatan.',
                'location' => 'Gedung A, Lantai 3, Ruang 305',
                'consultation_duration' => 20,
                'is_active' => true,
            ],
            [
                'name' => 'Klinik Bedah Umum',
                'slug' => 'klinik-bedah-umum',
                'code' => 'BDH',
                'queue_prefix' => 'G',
                'description' => 'Pelayanan bedah umum terpadu, konsultasi pra-bedah, perawatan luka, dan tindakan bedah minor & mayor.',
                'location' => 'Gedung B, Lantai 2, Sayap Timur',
                'consultation_duration' => 20,
                'is_active' => true,
            ],
        ];

        foreach ($clinicsData as $c) {
            Clinic::updateOrCreate(['code' => $c['code']], $c);
        }

        $servicesData = [
            [
                'title' => 'Instalasi Gawat Darurat (IGD) 24 Jam',
                'slug' => 'igd-24-jam',
                'category' => 'Layanan Darurat',
                'description' => 'Unit penanganan kedaruratan medis 24 jam dengan tim dokter spesialis emergensi, perawat terlatih, dan ambulans siaga.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'Rawat Jalan & Poliklinik Spesialis',
                'slug' => 'rawat-jalan-spesialis',
                'category' => 'Layanan Rawat Jalan',
                'description' => 'Konsultasi dokter spesialis berbagai disiplin ilmu kedokteran dengan sistem penjadwalan antrean digital.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'Rawat Inap Berbagai Kelas',
                'slug' => 'rawat-inap',
                'category' => 'Layanan Rawat Inap',
                'description' => 'Kamar perawatan yang higienis, tenang, dan nyaman mulai dari Kelas 3, Kelas 2, Kelas 1, VIP hingga VVIP.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'Laboratorium Patologi Klinik 24 Jam',
                'slug' => 'laboratorium-patologi',
                'category' => 'Layanan Penunjang Medis',
                'description' => 'Pemeriksaan darah lengkap, kimia darah, urinalisis, serologi, dan mikrobiologi dengan alat otomatis akurat.',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'Radiologi & Diagnostik Imaging',
                'slug' => 'radiologi-imaging',
                'category' => 'Layanan Penunjang Medis',
                'description' => 'Pemeriksaan X-Ray digital, Ultrasonografi (USG 4D), dan CT-Scan dengan interpretasi spesialis radiologi.',
                'is_active' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'Farmasi / Apotek 24 Jam',
                'slug' => 'farmasi-apotek',
                'category' => 'Layanan Farmasi',
                'description' => 'Penyediaan obat resep dan non-resep terstandar BPOM dengan sistem penyerahan obat tertib dan edukasi apoteker.',
                'is_active' => true,
                'sort_order' => 6,
            ],
        ];

        foreach ($servicesData as $s) {
            HospitalService::updateOrCreate(['slug' => $s['slug']], $s);
        }

        $facilitiesData = [
            [
                'name' => 'Intensive Care Unit (ICU) & HCU',
                'description' => 'Ruang perawatan intensif dengan monitor tanda vital terpusat, ventilator canggih, dan rasio perawat 1:1.',
                'location' => 'Gedung A, Lantai 3',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Kamar Bedah Sentral (Operating Theater)',
                'description' => 'Tiga kamar operasi berstandar HEPA filter laminar air flow untuk tindakan bedah steril berisiko rendah hingga tinggi.',
                'location' => 'Gedung A, Lantai 4',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Ambulans Gawat Darurat & Transport',
                'description' => 'Armada ambulans siaga 24 jam dengan peralatan resusitasi, oksigen sentral, dan AED portable.',
                'location' => 'Area Parkir Timur Dekat IGD',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Ruang Tunggu Pasien Ergonomis',
                'description' => 'Ruang tunggu ber-AC, kursi ergonomis, layar monitor pemanggilan antrean digital, dan akses Wi-Fi cepat.',
                'location' => 'Gedung A & B, Seluruh Lantai Poliklinik',
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Musholla & Sarana Ibadah',
                'description' => 'Musholla bersih dan nyaman yang terawat lengkap dengan tempat wudhu terpisah di setiap gedung.',
                'location' => 'Gedung A Lantai 1 & Gedung B Lantai 3',
                'is_active' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($facilitiesData as $f) {
            HospitalFacility::updateOrCreate(['name' => $f['name']], $f);
        }
    }

    private function seedUsersAndPersonnel(): void
    {
        $defaultPassword = Hash::make('Password123!');

        // 1. Super Admin
        $superAdmin = User::updateOrCreate(
            ['username' => 'superadmin'],
            [
                'name' => 'Super Administrator',
                'email' => 'superadmin@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_SUPER_ADMIN,
                'phone' => '081100000001',
                'email_verified_at' => now(),
            ]
        );

        // 2. Admin
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Administrator Operasional',
                'email' => 'admin@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_ADMIN,
                'phone' => '081100000002',
                'email_verified_at' => now(),
            ]
        );

        // 3. Doctors
        $doctorsData = [
            [
                'username' => 'dr.hendra',
                'name' => 'dr. Hendra Wijaya, Sp.PD',
                'email' => 'hendra@neoshospital.com',
                'phone' => '081233344401',
                'clinic_code' => 'INT',
                'specialization' => 'Spesialis Penyakit Dalam',
                'license' => 'SIP-510/SPPD/DKI/2021',
                'education' => 'Spesialis Ilmu Penyakit Dalam - Fakultas Kedokteran Universitas Indonesia',
                'bio' => 'Berpengalaman lebih dari 12 tahun dalam manajemen penyakit kronis seperti diabetes melitus, sindrom metabolik, dan nefropati.',
                'schedules' => [
                    ['day' => 1, 'start' => '08:00', 'end' => '12:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 2, 'start' => '08:00', 'end' => '12:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 3, 'start' => '08:00', 'end' => '12:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 4, 'start' => '08:00', 'end' => '12:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 5, 'start' => '08:00', 'end' => '11:30', 'duration' => 20, 'quota' => 15],
                ],
            ],
            [
                'username' => 'dr.siti',
                'name' => 'dr. Siti Rahma, Sp.A',
                'email' => 'siti@neoshospital.com',
                'phone' => '081233344402',
                'clinic_code' => 'ANA',
                'specialization' => 'Spesialis Anak (Pediatri)',
                'license' => 'SIP-742/SPA/DKI/2022',
                'education' => 'Spesialis Ilmu Kesehatan Anak - Fakultas Kedokteran Universitas Gadjah Mada',
                'bio' => 'Fokus pada kesehatan preventif anak, imunisasi, nutrisi pediatri, serta pencegahan dan penanganan stunting.',
                'schedules' => [
                    ['day' => 1, 'start' => '13:00', 'end' => '17:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 2, 'start' => '13:00', 'end' => '17:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 3, 'start' => '13:00', 'end' => '17:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 5, 'start' => '13:30', 'end' => '17:00', 'duration' => 20, 'quota' => 15],
                    ['day' => 6, 'start' => '09:00', 'end' => '13:00', 'duration' => 20, 'quota' => 18],
                ],
            ],
            [
                'username' => 'dr.budi',
                'name' => 'dr. Budi Santoso, Sp.JP',
                'email' => 'budi@neoshospital.com',
                'phone' => '081233344403',
                'clinic_code' => 'JAN',
                'specialization' => 'Spesialis Jantung & Pembuluh Darah',
                'license' => 'SIP-318/SPJP/DKI/2020',
                'education' => 'Spesialis Jantung dan Pembuluh Darah - Fakultas Kedokteran Universitas Airlangga',
                'bio' => 'Ahli kardiologi klinis dengan sertifikasi ekokardiografi lanjut dan pencegahan penyakit jantung koroner.',
                'schedules' => [
                    ['day' => 1, 'start' => '09:00', 'end' => '13:00', 'duration' => 25, 'quota' => 15],
                    ['day' => 3, 'start' => '09:00', 'end' => '13:00', 'duration' => 25, 'quota' => 15],
                    ['day' => 5, 'start' => '08:30', 'end' => '11:30', 'duration' => 25, 'quota' => 12],
                ],
            ],
            [
                'username' => 'dr.anwar',
                'name' => 'dr. Anwar Fauzi',
                'email' => 'anwar@neoshospital.com',
                'phone' => '081233344404',
                'clinic_code' => 'UMU',
                'specialization' => 'Dokter Umum',
                'license' => 'SIP-104/DU/DKI/2023',
                'education' => 'Profesi Dokter - Fakultas Kedokteran Universitas Indonesia',
                'bio' => 'Melayani konsultasi umum, penanganan infeksi akut, pemeriksaan medical check-up, dan rujukan spesialis.',
                'schedules' => [
                    ['day' => 1, 'start' => '08:00', 'end' => '14:00', 'duration' => 15, 'quota' => 30],
                    ['day' => 2, 'start' => '08:00', 'end' => '14:00', 'duration' => 15, 'quota' => 30],
                    ['day' => 3, 'start' => '08:00', 'end' => '14:00', 'duration' => 15, 'quota' => 30],
                    ['day' => 4, 'start' => '08:00', 'end' => '14:00', 'duration' => 15, 'quota' => 30],
                    ['day' => 5, 'start' => '08:00', 'end' => '14:00', 'duration' => 15, 'quota' => 30],
                    ['day' => 6, 'start' => '08:00', 'end' => '12:00', 'duration' => 15, 'quota' => 20],
                ],
            ],
            [
                'username' => 'dr.pudji',
                'name' => 'Pudji Sri Rasmiati, dr., Sp.B, FINACS, MPH',
                'email' => 'pudji@neoshospital.com',
                'phone' => '081299887766',
                'clinic_code' => 'BDH',
                'specialization' => 'Spesialis Bedah Umum',
                'license' => 'SIP-318/SPB/DKI/2021',
                'education' => 'SpB., MPH',
                'motto' => 'Mengutamakan ketelitian tindakan, keselamatan pasien, dan pemulihan optimal dengan empati penuh.',
                'schedule_note' => 'Jadwal sewaktu - waktu berubah. Info lebih lanjut silahkan hubungi bagian Pendaftaran.',
                'bio' => 'Pudji Sri Rasmiati, dr., Sp.B, FINACS, MPH adalah dokter spesialis bedah umum berpengalaman dengan keahlian bedah laparoskopi invasif minimal, bedah digestif, dan penanganan trauma bedah akut.',
                'schedules' => [
                    ['day' => 1, 'start' => '11:00', 'end' => '13:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 2, 'start' => '11:00', 'end' => '13:00', 'duration' => 20, 'quota' => 20],
                    ['day' => 4, 'start' => '11:00', 'end' => '13:00', 'duration' => 20, 'quota' => 20],
                ],
            ],
        ];

        foreach ($doctorsData as $d) {
            $user = User::updateOrCreate(
                ['username' => $d['username']],
                [
                    'name' => $d['name'],
                    'email' => $d['email'],
                    'password' => $defaultPassword,
                    'role' => User::ROLE_DOCTOR,
                    'phone' => $d['phone'],
                    'email_verified_at' => now(),
                ]
            );

            $clinic = Clinic::where('code', $d['clinic_code'])->first();

            $doc = Doctor::firstOrNew(['user_id' => $user->id]);
            if (! $doc->exists) {
                $doc->doctor_number = Doctor::generateDoctorNumber();
            }
            $doc->fill([
                'clinic_id' => $clinic?->id,
                'full_name' => $d['name'],
                'specialization' => $d['specialization'],
                'license_number' => $d['license'],
                'education' => $d['education'],
                'motto' => $d['motto'] ?? 'Memberikan pelayanan medis profesional dengan mengutamakan keselamatan pasien.',
                'schedule_note' => $d['schedule_note'] ?? 'Jadwal sewaktu - waktu berubah. Info lebih lanjut silahkan hubungi bagian Pendaftaran.',
                'biography' => $d['bio'],
                'status' => 'ACTIVE',
            ])->save();

            foreach ($d['schedules'] as $sch) {
                DoctorSchedule::updateOrCreate(
                    [
                        'doctor_id' => $doc->id,
                        'clinic_id' => $clinic->id,
                        'day_of_week' => $sch['day'],
                        'start_time' => $sch['start'],
                    ],
                    [
                        'end_time' => $sch['end'],
                        'consultation_duration' => $sch['duration'],
                        'quota' => $sch['quota'],
                        'status' => 'ACTIVE',
                    ]
                );
            }
        }

        // 4. Nurses
        $nurseUser = User::updateOrCreate(
            ['username' => 'nurse.maya'],
            [
                'name' => 'Ns. Maya Lestari, S.Kep',
                'email' => 'maya@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_NURSE,
                'phone' => '081299988801',
                'email_verified_at' => now(),
            ]
        );
        Staff::updateOrCreate(
            ['user_id' => $nurseUser->id],
            [
                'staff_number' => 'NUR-0001',
                'full_name' => 'Ns. Maya Lestari, S.Kep',
                'department' => 'Keperawatan & Rawat Jalan',
                'position' => 'Kepala Jaga Perawat',
                'phone' => '081299988801',
                'status' => 'ACTIVE',
            ]
        );

        // 5. Registration Staff
        $regUser = User::updateOrCreate(
            ['username' => 'staff.reg'],
            [
                'name' => 'Rina Kartika',
                'email' => 'reg@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_REGISTRATION,
                'phone' => '081299988802',
                'email_verified_at' => now(),
            ]
        );
        Staff::updateOrCreate(
            ['user_id' => $regUser->id],
            [
                'staff_number' => 'REG-0001',
                'full_name' => 'Rina Kartika',
                'department' => 'Admisi & Pendaftaran Pasien',
                'position' => 'Petugas Loket Utama',
                'phone' => '081299988802',
                'status' => 'ACTIVE',
            ]
        );

        // 6. Pharmacy Staff
        $pharmUser = User::updateOrCreate(
            ['username' => 'staff.pharmacy'],
            [
                'name' => 'Apt. Farhan Maulana, S.Farm',
                'email' => 'pharmacy@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_PHARMACY,
                'phone' => '081299988803',
                'email_verified_at' => now(),
            ]
        );
        Staff::updateOrCreate(
            ['user_id' => $pharmUser->id],
            [
                'staff_number' => 'FAR-0001',
                'full_name' => 'Apt. Farhan Maulana, S.Farm',
                'department' => 'Instalasi Farmasi',
                'position' => 'Apoteker Penanggung Jawab',
                'phone' => '081299988803',
                'status' => 'ACTIVE',
            ]
        );

        // 7. Laboratory Staff
        $labUser = User::updateOrCreate(
            ['username' => 'staff.lab'],
            [
                'name' => 'Dian Pratama, A.Md.AK',
                'email' => 'lab@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_LABORATORY,
                'phone' => '081299988804',
                'email_verified_at' => now(),
            ]
        );
        Staff::updateOrCreate(
            ['user_id' => $labUser->id],
            [
                'staff_number' => 'LAB-0001',
                'full_name' => 'Dian Pratama, A.Md.AK',
                'department' => 'Instalasi Laboratorium Patologi',
                'position' => 'Analis Kesehatan Medis',
                'phone' => '081299988804',
                'status' => 'ACTIVE',
            ]
        );

        // 8. Radiology Staff
        $radUser = User::updateOrCreate(
            ['username' => 'staff.radiology'],
            [
                'name' => 'Riko Pratama, A.Md.Rad',
                'email' => 'radiology@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_RADIOLOGY,
                'phone' => '081299988805',
                'email_verified_at' => now(),
            ]
        );
        Staff::updateOrCreate(
            ['user_id' => $radUser->id],
            [
                'staff_number' => 'RAD-0001',
                'full_name' => 'Riko Pratama, A.Md.Rad',
                'department' => 'Instalasi Radiologi & Imaging',
                'position' => 'Radiografer Utama',
                'phone' => '081299988805',
                'status' => 'ACTIVE',
            ]
        );

        // 9. Cashier Staff
        $cashierUser = User::updateOrCreate(
            ['username' => 'staff.cashier'],
            [
                'name' => 'Siti Nurhaliza, S.Ak',
                'email' => 'cashier@neoshospital.com',
                'password' => $defaultPassword,
                'role' => User::ROLE_CASHIER,
                'phone' => '081299988806',
                'email_verified_at' => now(),
            ]
        );
        Staff::updateOrCreate(
            ['user_id' => $cashierUser->id],
            [
                'staff_number' => 'KAS-0001',
                'full_name' => 'Siti Nurhaliza, S.Ak',
                'department' => 'Kasir & Keuangan Operasional',
                'position' => 'Petugas Kasir Medis',
                'phone' => '081299988806',
                'status' => 'ACTIVE',
            ]
        );

        // 10. Seed 10 Realistic Patients
        $patientsData = [
            ['patient1', 'Ahmad Fadillah', 'ahmad@example.com', '3171011508890001', '1989-08-15', 'L', 'O', 'Jl. Salemba Raya No. 42, Senen, Jakarta Pusat', '081288810001'],
            ['patient2', 'Dewi Anggraini', 'dewi@example.com', '3171015203920002', '1992-03-12', 'P', 'A', 'Jl. Cempaka Putih Tengah No. 18, Jakarta Pusat', '081288810002'],
            ['patient3', 'Bambang Kusumo', 'bambang@example.com', '3171022106750003', '1975-06-21', 'L', 'B', 'Jl. Kramat Jaya No. 89, Johar Baru, Jakarta Pusat', '081288810003'],
            ['patient4', 'Ratna Sari', 'ratna@example.com', '3171026511950004', '1995-11-25', 'P', 'AB', 'Jl. Rawamangun Muka No. 5, Jakarta Timur', '081288810004'],
            ['patient5', 'Eko Prasetyo', 'eko@example.com', '3171031001830005', '1983-01-10', 'L', 'O', 'Jl. Kebon Sirih No. 102, Menteng, Jakarta Pusat', '081288810005'],
            ['patient6', 'Nur Hidayah', 'nur@example.com', '3171044404980006', '1998-04-04', 'P', 'B', 'Jl. Percetakan Negara No. 34, Jakarta Pusat', '081288810006'],
            ['patient7', 'Rudi Hermawan', 'rudi@example.com', '3171051909870007', '1987-09-19', 'L', 'A', 'Jl. Matraman Raya No. 76, Jakarta Timur', '081288810007'],
            ['patient8', 'Sri Wahyuni', 'sri@example.com', '3171065712790008', '1979-12-17', 'P', 'O', 'Jl. Gunung Sahari No. 12, Sawah Besar, Jakarta Pusat', '081288810008'],
            ['patient9', 'Agus Setiawan', 'agus@example.com', '3171072305910009', '1991-05-23', 'L', 'AB', 'Jl. Bungur Besar No. 55, Senen, Jakarta Pusat', '081288810009'],
            ['patient10', 'Tri Astuti', 'tri@example.com', '3171086010940010', '1994-10-20', 'P', 'A', 'Jl. Bendungan Hilir No. 88, Tanah Abang, Jakarta Pusat', '081288810010'],
        ];

        foreach ($patientsData as $idx => [$uname, $pName, $pMail, $nik, $dob, $gender, $blood, $address, $phone]) {
            $u = User::updateOrCreate(
                ['username' => $uname],
                [
                    'name' => $pName,
                    'email' => $pMail,
                    'password' => $defaultPassword,
                    'role' => User::ROLE_PATIENT,
                    'phone' => $phone,
                    'email_verified_at' => now(),
                ]
            );

            $patientNum = sprintf('RM-%s-%06d', date('Y'), $idx + 1);

            Patient::updateOrCreate(
                ['user_id' => $u->id],
                [
                    'patient_number' => $patientNum,
                    'nik' => $nik,
                    'full_name' => $pName,
                    'date_of_birth' => $dob,
                    'gender' => $gender,
                    'blood_type' => $blood,
                    'address' => $address,
                    'phone' => $phone,
                    'whatsapp' => $phone,
                    'emergency_contact_name' => 'Keluarga ' . explode(' ', $pName)[0],
                    'emergency_contact_phone' => '0812999000' . ($idx + 1),
                    'emergency_contact_relation' => 'Keluarga Kandung',
                    'allergy_notes' => $idx % 3 === 0 ? 'Alergi penisilin dan amoksisilin' : null,
                ]
            );
        }
    }

    private function seedMedicines(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $medicines = [
            ['MED-001', 'Paracetamol 500mg', 'Analgesik & Antipiretik', 'Tablet', 5000, 250, 50, 'BTH-2026-001', '2028-12-31', 'Meredakan sakit kepala, demam, dan nyeri ringan.'],
            ['MED-002', 'Amoxicillin 500mg', 'Antibiotik', 'Kapsul', 15000, 180, 40, 'BTH-2026-002', '2027-10-31', 'Antibiotik spektrum luas untuk infeksi bakteri.'],
            ['MED-003', 'Amlodipine 10mg', 'Kardiovaskular / Antihipertensi', 'Tablet', 12000, 150, 30, 'BTH-2026-003', '2028-05-31', 'Mengontrol tekanan darah tinggi pada penderita hipertensi.'],
            ['MED-004', 'Metformin 500mg', 'Antidiabetes Oral', 'Tablet', 10000, 200, 40, 'BTH-2026-004', '2028-08-31', 'Mengontrol kadar glukosa darah pada penderita Diabetes Melitus Tipe 2.'],
            ['MED-005', 'Omeprazole 20mg', 'Gastrointestinal (Lambung)', 'Kapsul', 22000, 120, 25, 'BTH-2026-005', '2027-11-30', 'Penurun produksi asam lambung untuk GERD dan tukak lambung.'],
            ['MED-006', 'Cetirizine 10mg', 'Antihistamin / Alergi', 'Tablet', 8000, 160, 30, 'BTH-2026-006', '2028-04-30', 'Meredakan gejala alergi, rinitis, dan gatal-gatal.'],
            ['MED-007', 'Cefixime 100mg', 'Antibiotik Sefalosporin', 'Kapsul', 35000, 90, 20, 'BTH-2026-007', '2027-09-30', 'Antibiotik infeksi saluran kemih dan saluran pernapasan.'],
            ['MED-008', 'Atorvastatin 20mg', 'Kardiovaskular / Penurun Kolesterol', 'Tablet', 28000, 110, 25, 'BTH-2026-008', '2028-02-28', 'Menurunkan kadar kolesterol LDL dan trigliserida.'],
        ];

        foreach ($medicines as [$sku, $name, $cat, $unit, $price, $stock, $minStock, $bth, $exp, $desc]) {
            $med = Medicine::updateOrCreate(
                ['sku' => $sku],
                [
                    'name' => $name,
                    'category' => $cat,
                    'unit' => $unit,
                    'price' => $price,
                    'stock' => $stock,
                    'minimum_stock' => $minStock,
                    'batch_number' => $bth,
                    'expiry_date' => $exp,
                    'description' => $desc,
                    'is_active' => true,
                ]
            );

            // Record initial movement in ledger if not yet recorded
            if (! MedicineStockMovement::where('medicine_id', $med->id)->exists()) {
                MedicineStockMovement::create([
                    'medicine_id' => $med->id,
                    'type' => MedicineStockMovement::TYPE_RECEIVE,
                    'before_stock' => 0,
                    'quantity' => $stock,
                    'after_stock' => $stock,
                    'reference_number' => 'PO-INIT-20260901',
                    'notes' => 'Penerimaan stok awal sistem farmasi',
                    'created_by' => $admin?->id ?? 1,
                ]);
            }
        }
    }

    private function seedInpatient(): void
    {
        $wardsData = [
            [
                'name' => 'Bangsal Melati (Perawatan Dewasa Umum)',
                'gender_policy' => 'ALL',
                'description' => 'Bangsal perawatan umum dengan fasilitas penunjang lengkap dan perawat jaga 24 jam.',
                'rooms' => [
                    ['room_number' => '101', 'class' => 'KELAS_1', 'price' => 350000, 'beds' => ['101-A', '101-B']],
                    ['room_number' => '102', 'class' => 'KELAS_2', 'price' => 250000, 'beds' => ['102-A', '102-B', '102-C']],
                    ['room_number' => '103', 'class' => 'KELAS_3', 'price' => 150000, 'beds' => ['103-A', '103-B', '103-C', '103-D']],
                ],
            ],
            [
                'name' => 'Bangsal Paviliun Kencana (VIP & VVIP)',
                'gender_policy' => 'ALL',
                'description' => 'Paviliun privat dengan kenyamanan ekstra, sofa pendamping, smart TV, dan lemari es mini.',
                'rooms' => [
                    ['room_number' => '201', 'class' => 'VIP', 'price' => 750000, 'beds' => ['201-VIP']],
                    ['room_number' => '202', 'class' => 'VVIP', 'price' => 1250000, 'beds' => ['202-VVIP']],
                ],
            ],
            [
                'name' => 'Unit Perawatan Intensif (ICU)',
                'gender_policy' => 'ALL',
                'description' => 'Ruang khusus perawatan pasien kritis dengan monitoring hemodinamik ketat.',
                'rooms' => [
                    ['room_number' => 'ICU-1', 'class' => 'ICU', 'price' => 1500000, 'beds' => ['BED-ICU-1', 'BED-ICU-2']],
                ],
            ],
        ];

        foreach ($wardsData as $wData) {
            $ward = Ward::updateOrCreate(['name' => $wData['name']], [
                'gender_policy' => $wData['gender_policy'],
                'description' => $wData['description'],
            ]);

            foreach ($wData['rooms'] as $rData) {
                $room = Room::updateOrCreate(
                    ['ward_id' => $ward->id, 'room_number' => $rData['room_number']],
                    [
                        'room_class' => $rData['class'],
                        'price_per_day' => $rData['price'],
                    ]
                );

                foreach ($rData['beds'] as $bNum) {
                    Bed::updateOrCreate(
                        ['room_id' => $room->id, 'bed_number' => $bNum],
                        ['status' => Bed::STATUS_AVAILABLE]
                    );
                }
            }
        }
    }

    private function seedArticles(): void
    {
        $admin = User::where('role', User::ROLE_ADMIN)->first();

        $catKesehatan = ArticleCategory::updateOrCreate(
            ['slug' => 'tips-kesehatan'],
            ['name' => 'Tips Kesehatan', 'description' => 'Informasi praktis seputar pola hidup sehat dan pencegahan penyakit.']
        );

        $catPenyakit = ArticleCategory::updateOrCreate(
            ['slug' => 'informasi-penyakit'],
            ['name' => 'Informasi Penyakit', 'description' => 'Panduan medis mengenai gejala, penyebab, dan pengobatan penyakit.']
        );

        $articles = [
            [
                'title' => 'Mengenal Tanda Awal Hipertensi dan Langkah Pencegahannya',
                'slug' => 'mengenal-tanda-awal-hipertensi',
                'category_id' => $catPenyakit->id,
                'author_id' => $admin?->id,
                'excerpt' => 'Hipertensi kerap disebut sebagai the silent killer karena sering kali tidak menunjukkan gejala yang kentara hingga menimbulkan komplikasi.',
                'content' => "Hipertensi atau tekanan darah tinggi adalah kondisi di mana tekanan darah terhadap dinding arteri melebihi 140/90 mmHg pada pemeriksaan berkala.\n\nFaktor risiko utama meliputi konsumsi garam berlebih, kurang aktivitas fisik, obesitas, merokok, dan faktor genetik.\n\nPencegahan efektif meliputi:\n1. Batasi konsumsi natrium maksimal 1 sendok teh garam per hari.\n2. Rutin berolahraga aerobik minimal 150 menit per minggu.\n3. Pertahankan indeks massa tubuh (BMI) dalam rentang normal.\n4. Cek tekanan darah secara berkala di poliklinik atau fasilitas kesehatan terdekat.",
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Pentingnya Imunisasi Dasar Lengkap untuk Masa Depan Buah Hati',
                'slug' => 'pentingnya-imunisasi-dasar-lengkap',
                'category_id' => $catKesehatan->id,
                'author_id' => $admin?->id,
                'excerpt' => 'Imunisasi merupakan investasi kesehatan paling efektif dalam melindungi anak dari berbagai penyakit infeksi berbahaya yang dapat dicegah.',
                'content' => "Imunisasi merangsang sistem kekebalan tubuh anak untuk memproduksi antibodi spesifik terhadap patogen penyebab penyakit seperti Hepatitis B, Polio, Campak, Difteri, dan Tetanus.\n\nJadwal imunisasi yang tepat waktu sangat krusial untuk memberikan proteksi maksimal pada masa keemasan tumbuh kembang anak.\n\nKonsultasikan jadwal imunisasi buah hati Anda di Poli Anak NEOS HOSPITAL bersama dokter spesialis anak kami.",
                'status' => Article::STATUS_PUBLISHED,
                'published_at' => now()->subDays(7),
            ],
        ];

        foreach ($articles as $art) {
            Article::updateOrCreate(['slug' => $art['slug']], $art);
        }
    }

    private function seedMcuPackages(): void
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
            \App\Models\McuPackage::updateOrCreate(['slug' => $pkg['slug']], $pkg);
        }
    }
}
