# SKAGATA HOSPITAL — Hospital Information & Patient Management System

> **Sistem Informasi Manajemen Rumah Sakit & Portal Pasien Terpadu Full-Stack**  
> Dibangun dengan arsitektur tangguh berbasis **Laravel 12**, **MySQL**, **Blade**, **Tailwind CSS v4**, dan **Alpine.js**.

---

## 1. Ikhtisar & Arsitektur Sistem

**SKAGATA HOSPITAL** adalah sistem manajemen rumah sakit skala produksi yang menghubungkan seluruh siklus operasional fasilitas kesehatan secara *end-to-end* tanpa *mockup* dan tanpa *placeholder data*:

```
DATABASE ➔ MODEL ➔ MIGRATION ➔ RELATIONSHIP ➔ POLICY ➔ FORM REQUEST ➔ SERVICE ➔ CONTROLLER ➔ ROUTE ➔ BLADE ➔ ALPINE.JS ➔ AUTOMATED TESTS
```

### Prinsip Utama Rekayasa Perangkat Lunak:
- **Anti-Slop Design:** Mengikuti standar ketat tipografi jujur, kontras warna aksesibel WCAG AA (tanpa gradien ungu-kebiruan artifisial), metrik numerik nyata yang terikat langsung ke basis data (jika nilai 0, ditampilkan 0), dan responsivitas penuh dari layar *smartphone* hingga desktop monitor *clinical workstation*.
- **Database Concurrency & Anti-Collision Locks:**
  - `slot_lock_key` unik (`DOC_{doctor_id}_{date}_{time}`) pada tabel `appointments` guna mencegah pemesanan ganda (*double booking*) oleh dua pasien berbeda pada sepersekian detik yang sama.
  - `active_bed_lock` unik (`BED_{bed_id}`) pada tabel `admissions` guna menjamin tempat tidur rawat inap tidak dapat ditempati oleh lebih dari 1 pasien secara bersamaan.
  - Buku besar mutasi obat (*Stock Movement Ledger*) dengan penguncian baris (`lockForUpdate()`) guna mengeliminasi risiko stok obat negatif saat penebusan resep serentak.
- **Isolasi Privasi & Kepatuhan HIPAA/Kemenkes:**
  - Berkas PDF rekam medis, rujukan, hasil laboratorium, dan *dump database* disimpan dalam *Private Storage* (`storage/app/private/`), tertutup dari akses HTTP publik langsung. Berkas hanya dapat diunduh melalui *streamed response* yang diverifikasi oleh *Policy* dan *Gate* hak akses.

---

## 2. Matriks Akun Pengguna (Pre-Seeded)

Semua akun di bawah telah tersedia di basis data melalui `php artisan db:seed`.  
**Kata sandi default untuk seluruh akun staf dan pasien:** `Password123!`

| Role / Peran | Nama | Username | Email | Modul Akses Utama |
| :--- | :--- | :--- | :--- | :--- |
| **SUPER_ADMIN** | Super Administrator SKAGATA | `superadmin` | `superadmin@skagata.id` | Konfigurasi Sistem, Audit Trail, Backup DB, Telemetri Kesehatan |
| **ADMIN** | Administrator Rumah Sakit | `admin` | `admin@skagata.id` | Manajemen Master Data, Poliklinik, Dokter, Billing, Laporan |
| **DOCTOR** | dr. Budi Santoso, Sp.PD | `dr_budi` | `dr.budi@skagata.id` | Workstation Dokter, Konsultasi SOAP, E-Resep, Order Laboratorium |
| **DOCTOR** | dr. Siti Rahmawati, Sp.A | `dr_siti` | `dr.siti@skagata.id` | Poliklinik Anak, Rekam Medis Pasien Anak |
| **DOCTOR** | dr. Andi Wijaya, Sp.B | `dr_andi` | `dr.andi@skagata.id` | Poliklinik Bedah, Riwayat Tindakan Operasi |
| **DOCTOR** | dr. Maya Putri, Sp.OG | `dr_maya` | `dr.maya@skagata.id` | Poliklinik Kandungan & Kebidanan |
| **DOCTOR** | dr. Ahmad Hidayat, Sp.JP | `dr_ahmad` | `dr.ahmad@skagata.id` | Poliklinik Jantung & Pembuluh Darah |
| **NURSE** | Ns. Ratna Dewi, S.Kep | `nurse_ratna` | `nurse.ratna@skagata.id` | Manajemen Rawat Inap, Bed Map, Admisi Pasien, Discharge |
| **NURSE** | Ns. Dedi Kurniawan, S.Kep | `nurse_dedi` | `nurse.dedi@skagata.id` | Bangsal & Pengawasan Kamar Pasien |
| **REGISTRATION**| Resepsionis Citra Lestari | `staff_reg1` | `reg.citra@skagata.id` | Monitor Antrean Poliklinik, Panggilan Loket, Check-In Pasien |
| **PHARMACY** | Apt. Rina Anggraini, S.Farm | `pharm_rina` | `pharm.rina@skagata.id` | Antrean Resep, Verifikasi Obat, Penyerahan & Kartu Stok |
| **LABORATORY** | Analis Farhan Nugraha, A.Md.AK| `lab_farhan` | `lab.farhan@skagata.id` | Pengambilan Sampel, Input Hasil Pemeriksaan Lab, Validasi |
| **PATIENT** | Joko Susilo (Pasien Terdaftar)| `pasien_joko` | `pasien.joko@example.com` | Booking Janji Temu, Riwayat Medis, Resep, Invoice & QRIS |
| **PATIENT** | Maria Ulfah (Pasien Terdaftar)| `pasien_maria`| `pasien.maria@example.com`| Reservasi Poli, Unduh Surat Konfirmasi & Pembayaran |

---

## 3. Fitur & Alur Kerja Bisnis Utama

### A. Situs Publik & Verifikasi Dokumen
- **Halaman Beranda & Profil Rumah Sakit:** Informasi profil, daftar dokter spesialis, jadwal poliklinik interaktif, layanan darurat IGD 24 Jam, fasilitas rawat inap, dan artikel edukasi kesehatan.
- **Verifikasi Keaslian Dokumen Medis:** Fitur scan QR code / masukkan kode dokumen (`/verify/{document_code}`) untuk memvalidasi keabsahan surat keterangan dokter, hasil lab, atau resume medis tanpa membocorkan data rahasia.

### B. Portal Pasien
- **Pendaftaran Mandiri & Pembuatan Nomor Rekam Medis (RM):** Otomatis menghasilkan format `RM-YYYY-XXXXXX`.
- **Reservasi Janji Temu Dinamis:** Menggunakan Alpine.js untuk memuat ketersediaan kuota dan slot waktu dokter secara *real-time* via AJAX.
- **Portal Rekam Medis & Riwayat Resep:** Pasien dapat meninjau riwayat diagnosis, instruksi pemakaian obat, dan status hasil laboratorium.
- **Pembayaran Billing Interaktif:** Integrasi simulator payment gateway untuk pembayaran biaya konsultasi atau tagihan rawat inap secara instan melalui simulasi QRIS / Virtual Account.

### C. Clinical Workstation Dokter
- **Antrean Pasien Poliklinik:** Daftar pasien menunggu sesi periksa per hari.
- **Formulir Rekam Medis Terstandar (SOAP):**
  - *Subjective:* Keluhan utama dan riwayat penyakit saat ini.
  - *Objective:* Tanda-tanda vital lengkap (Tekanan darah, Nadi, Laju respirasi, Suhu, SpO2, Berat & Tinggi badan).
  - *Assessment:* Diagnosis utama (ICD-10) dan diagnosis banding.
  - *Plan:* Rencana terapi medis dan edukasi pasien.
- **E-Prescribing (Resep Elektronik Terintegrasi):** Dokter dapat memilih obat terdaftar, mengatur dosis, frekuensi, durasi, dan catatan aturan pakai dalam satu formulir dinamis.
- **Permintaan Pemeriksaan Penunjang:** Pembuatan order laboratorium patologi klinik dan radiologi langsung dari ruang pemeriksaan.

### D. Manajemen Staf Farmasi & Kartu Stok
- **Antrean Penebusan Resep:** Farmasis memeriksa resep aktif, validasi dosis, dan ketersediaan stok fisik.
- **Buku Besar Stok Otomatis:** Setiap penyerahan obat memotong stok dan mencatat `MedicineStockMovement` (tipe: `DISPENSE`) lengkap dengan nama petugas dan nomor referensi resep.
- **Stock Opname:** Fitur penyesuaian stok fisik manual (`ADJUSTMENT`) dengan pencatatan audit.

### E. Manajemen Rawat Inap & Keperawatan
- **Peta Okupansi Tempat Tidur (Bed Map):** Visualisasi *real-time* status tempat tidur (Tersedia, Terisi, Dalam Perawatan) berdasarkan Bangsal dan Kelas Kamar (VVIP, VIP, Kelas 1, 2, 3, ICU).
- **Admisi Rawat Inap:** Penempatan pasien dengan jaminan *active bed lock*.
- **Pelepasan & Tagihan Pasien (*Discharge*):** Otomatis menghitung lama hari rawat, melepas status kamar menjadi tersedia, dan membuat faktur (*invoice*) biaya akomodasi kamar.

### F. Manajemen Billing & Kasir
- Penggabungan biaya konsultasi dokter, tindakan medis, perbekalan farmasi, tes laboratorium, dan rawat inap ke dalam satu faktur terpadu.
- Pencetakan struk dan faktur pembayaran dalam format PDF siap cetak.

### G. Superadmin & Tata Kelola Keamanan
- **Audit Trail Komprehensif:** Setiap tindakan penting (login, pendaftaran pasien, penegakan diagnosis, mutasi stok, admisi, pembayaran) dicatat lengkap dengan IP address, User-Agent, *payload*, dan perubahan data *before-after*.
- **Cadangan Basis Data Terenkripsi & Verifikasi Hash:** Membuat arsip dump SQL secara mandiri dengan verifikasi integritas hash SHA-256 dan unduhan aman.
- **Telemetri Kesehatan Server:** Pemantauan latensi kueri basis data, izin tulis *disk storage* publik dan privat, serta antrean *background jobs*.

---

## 4. Panduan Menjalankan Sistem Secara Lokal

### Prasyarat:
- PHP >= 8.2 (dengan ekstensi `pdo_mysql`, `pdo_sqlite`, `mbstring`, `openssl`, `gd`, `fileinfo`)
- Composer >= 2.x
- Node.js >= 18.x & NPM
- MySQL Server (misal via XAMPP)

### Langkah Instalasi:

1. **Clone repository dan buka direktori proyek:**
   ```bash
   cd d:\project\web-rumahsakit
   ```

2. **Pasang dependensi PHP dan Node.js:**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi Environment:**
   Pastikan file `.env` telah disesuaikan dengan koneksi basis data MySQL:
   ```env
   APP_NAME="SKAGATA HOSPITAL"
   APP_ENV=local
   APP_KEY=base64:...
   APP_DEBUG=true
   APP_URL=http://localhost:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=web_rumahsakit
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. **Jalankan Migrasi & Seeder Lengkap:**
   ```bash
   php artisan migrate:fresh --seed
   ```

5. **Buat Symlink Storage:**
   ```bash
   php artisan storage:link
   ```

6. **Kompilasi Aset Frontend (Tailwind CSS v4 + Alpine.js):**
   ```bash
   npm run build
   ```
   *(Atau jalankan `npm run dev` untuk pengembangan aktif dengan hot module replacement)*

7. **Jalankan Server Lokal:**
   ```bash
   php artisan serve
   ```
   Aplikasi siap diakses pada browser di: **[http://localhost:8000](http://localhost:8000)**.

---

## 5. Pengujian Otomatis (*Automated Testing Suite*)

Sistem telah dilengkapi dengan *Automated Feature & Unit Testing Suite* komprehensif yang menguji seluruh logika inti tanpa bergantung pada data manual:

```bash
php artisan test
```

### Hasil Verifikasi Uji Otomatis:
```text
   PASS  Tests\Unit\ExampleTest
  ✓ that true is true

   PASS  Tests\Feature\AppointmentBookingTest
  ✓ patient can view appointment booking page
  ✓ patient can fetch available slots via ajax
  ✓ patient can successfully book appointment
  ✓ booking fails when date is in the past
  ✓ booking fails when complaint is too short
  ✓ patient can cancel their own confirmed appointment

   PASS  Tests\Feature\AppointmentConcurrencyTest
  ✓ same slot cannot be booked twice by different patients
  ✓ booking fails when doctor daily quota is exhausted

   PASS  Tests\Feature\AuthenticationTest
  ✓ login page is accessible
  ✓ register page is accessible
  ✓ patient can register successfully with medical record generated
  ✓ user can login with valid credentials and redirects by role
  ✓ login fails with invalid credentials
  ✓ login rate limiting locks out after 5 failed attempts
  ✓ suspended user is blocked from protected routes

   PASS  Tests\Feature\BackupTest
  ✓ superadmin can access backup management page
  ✓ superadmin can generate database backup
  ✓ superadmin can verify backup integrity checksum
  ✓ superadmin can download backup archive
  ✓ non superadmin cannot access backup system

   PASS  Tests\Feature\BedAssignmentTest
  ✓ nurse can admit patient to available bed
  ✓ cannot admit another patient to occupied bed
  ✓ nurse can discharge patient and release bed lock

   PASS  Tests\Feature\ExampleTest
  ✓ the application returns a successful response

   PASS  Tests\Feature\PatientIsolationTest
  ✓ patient a cannot view patient b medical record
  ✓ patient a cannot view patient b invoice
  ✓ patient a cannot view patient b laboratory results
  ✓ patient cannot access staff or admin dashboards

   PASS  Tests\Feature\PharmacyStockTest
  ✓ doctor can create prescription
  ✓ pharmacist can dispense prescription and stock is deducted in ledger
  ✓ dispense fails when stock is insufficient
  ✓ pharmacist can adjust stock manually

Tests:    33 passed (163 assertions)
Duration: 4.10s
```

---

## 6. Struktur Direktori Utama

```
d:\project\web-rumahsakit\
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # Master Data, Poli, Dokter, Billing, Laporan
│   │   │   ├── Api/                # Payment Gateway Webhook Callback
│   │   │   ├── Auth/               # Autentikasi, Registrasi Pasien & Logout
│   │   │   ├── Doctor/             # Workstation SOAP, Resep & Rekam Medis
│   │   │   ├── Patient/            # Portal Pasien, Janji Temu, Billing, Lab
│   │   │   ├── PublicSite/         # Profil RS, Jadwal Dokter, Verifikasi Dokumen
│   │   │   ├── Staff/              # Loket Pendaftaran, Farmasi, Lab, Keperawatan
│   │   │   └── SuperAdmin/         # Pengaturan Branding, Audit Trail, Backup, Health
│   │   ├── Middleware/             # EnsureRole, EnsureUserNotSuspended
│   │   └── Requests/               # Validasi Form Requests
│   ├── Models/                     # 17 Eloquent Models dengan Relasi & Scope
│   ├── Policies/                   # Otorisasi Pasien, Rekam Medis, Invoice, Dokumen
│   └── Services/                   # AppointmentService, QueueService, PharmacyService,
│                                   # InpatientService, BillingService, BackupService, dll.
├── database/
│   ├── migrations/                 # 16 File Migrasi Basis Data
│   └── seeders/                    # DatabaseSeeder komprehensif
├── resources/
│   ├── css/app.css                 # Tailwind CSS v4 Stylesheet
│   ├── js/app.js                   # Alpine.js Entry Point
│   └── views/                      # 40+ Blade Views (Layouts, Portals, Errors, PDF)
├── routes/
│   └── web.php                     # Pemetaan Seluruh Rute Berdasarkan Peran
├── storage/
│   └── app/
│       ├── private/                # Penyimpanan Terisolasi (PDF Medis, Backup SQL)
│       └── public/                 # Aset Publik (Foto Dokter, Logo Rumah Sakit)
└── tests/
    └── Feature/                    # Test Suite Otomatis Lengkap
```

---

## 7. Lisensi

Dikembangkan secara khusus untuk **SKAGATA HOSPITAL** dengan standar rekayasa perangkat lunak enterprise.  
Hak Cipta &copy; 2026 SKAGATA HOSPITAL. Seluruh hak cipta dilindungi undang-undang.
