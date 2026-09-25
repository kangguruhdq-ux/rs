<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\HospitalFacility;
use App\Models\HospitalService;
use App\Models\Invoice;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Setting;
use App\Models\User;
use App\Services\WhatsAppNotificationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentAndQueueDisplayTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);
    }

    public function test_admin_can_crud_medicines(): void
    {
        // 1. List
        $response = $this->actingAs($this->adminUser)->get(route('admin.medicines.index'));
        $response->assertStatus(200);

        // 2. Create & Store
        $storeResponse = $this->actingAs($this->adminUser)->post(route('admin.medicines.store'), [
            'sku' => 'MED-TEST-001',
            'name' => 'Paracetamol 500mg Test',
            'category' => 'Analgesik',
            'unit' => 'Tablet',
            'price' => 12000,
            'stock' => 50,
            'minimum_stock' => 10,
            'is_active' => 1,
        ]);
        $storeResponse->assertRedirect(route('admin.medicines.index'));
        $this->assertDatabaseHas('medicines', ['sku' => 'MED-TEST-001', 'name' => 'Paracetamol 500mg Test']);

        $med = Medicine::where('sku', 'MED-TEST-001')->first();

        // 3. Update
        $updateResponse = $this->actingAs($this->adminUser)->put(route('admin.medicines.update', $med), [
            'sku' => 'MED-TEST-001',
            'name' => 'Paracetamol Forte 650mg',
            'category' => 'Analgesik',
            'unit' => 'Kaplet',
            'price' => 18000,
            'minimum_stock' => 15,
            'is_active' => 1,
        ]);
        $updateResponse->assertRedirect(route('admin.medicines.index'));
        $this->assertDatabaseHas('medicines', ['name' => 'Paracetamol Forte 650mg', 'price' => 18000]);

        // 4. Adjust Stock
        $adjustResponse = $this->actingAs($this->adminUser)->post(route('admin.medicines.adjust', $med), [
            'adjustment_type' => 'IN',
            'quantity' => 25,
            'notes' => 'Penerimaan stok tambahan',
        ]);
        $adjustResponse->assertSessionHas('success');
        $this->assertEquals(75, $med->fresh()->stock);

        // 5. Delete
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('admin.medicines.destroy', $med));
        $deleteResponse->assertRedirect(route('admin.medicines.index'));
        $this->assertDatabaseMissing('medicines', ['id' => $med->id]);
    }

    public function test_admin_can_crud_facilities_with_photo(): void
    {
        Storage::fake('public');

        $fakePhoto = UploadedFile::fake()->image('facility-test.jpg', 800, 600);

        // 1. Store
        $storeResponse = $this->actingAs($this->adminUser)->post(route('admin.facilities.store'), [
            'name' => 'Laboratorium Kateterisasi Jantung (Cath Lab)',
            'location' => 'Gedung Bedah, Lantai 2',
            'description' => 'Fasilitas kateterisasi jantung modern dengan angiografi fluoroskopi.',
            'sort_order' => 1,
            'is_active' => 1,
            'photo' => $fakePhoto,
        ]);
        $storeResponse->assertRedirect(route('admin.facilities.index'));

        $facility = HospitalFacility::where('name', 'Laboratorium Kateterisasi Jantung (Cath Lab)')->first();
        $this->assertNotNull($facility);
        $this->assertNotNull($facility->photo);
        Storage::disk('public')->assertExists($facility->photo);
        $this->assertStringContainsString('storage/', $facility->photo_url);

        // 2. Update
        $newPhoto = UploadedFile::fake()->image('facility-cathlab-new.jpg', 800, 600);
        $updateResponse = $this->actingAs($this->adminUser)->put(route('admin.facilities.update', $facility), [
            'name' => 'Pusat Intervensi Jantung & Cath Lab Terpadu',
            'location' => 'Gedung Bedah, Lantai 2',
            'description' => 'Diperbarui dengan sistem hemodinamik digital.',
            'sort_order' => 2,
            'is_active' => 1,
            'photo' => $newPhoto,
        ]);
        $updateResponse->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseHas('hospital_facilities', ['name' => 'Pusat Intervensi Jantung & Cath Lab Terpadu']);

        // 3. Delete
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('admin.facilities.destroy', $facility));
        $deleteResponse->assertRedirect(route('admin.facilities.index'));
        $this->assertDatabaseMissing('hospital_facilities', ['id' => $facility->id]);
    }

    public function test_admin_can_crud_hospital_services(): void
    {
        Storage::fake('public');
        $fakeImg = UploadedFile::fake()->image('service-mri.jpg', 800, 600);

        // Store
        $storeResponse = $this->actingAs($this->adminUser)->post(route('admin.services.store'), [
            'title' => 'Pemeriksaan MRI 1.5 Tesla',
            'category' => 'Radiologi & Imaging',
            'description' => 'Pemeriksaan resonansi magnetik resolusi tinggi.',
            'sort_order' => 3,
            'is_active' => 1,
            'image' => $fakeImg,
        ]);
        $storeResponse->assertRedirect(route('admin.services.index'));

        $service = HospitalService::where('title', 'Pemeriksaan MRI 1.5 Tesla')->first();
        $this->assertNotNull($service);
        $this->assertNotNull($service->image);
        Storage::disk('public')->assertExists($service->image);

        // Update
        $updateResponse = $this->actingAs($this->adminUser)->put(route('admin.services.update', $service), [
            'title' => 'Pemeriksaan MRI 3.0 Tesla Silent Scan',
            'category' => 'Radiologi & Imaging',
            'description' => 'Pemeriksaan cepat tanpa suara bising.',
            'sort_order' => 1,
            'is_active' => 1,
        ]);
        $updateResponse->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseHas('hospital_services', ['title' => 'Pemeriksaan MRI 3.0 Tesla Silent Scan']);

        // Delete
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('admin.services.destroy', $service));
        $deleteResponse->assertRedirect(route('admin.services.index'));
        $this->assertDatabaseMissing('hospital_services', ['id' => $service->id]);
    }

    public function test_admin_can_crud_articles_with_featured_image(): void
    {
        Storage::fake('public');
        $cat = ArticleCategory::create(['name' => 'Jantung Sehat', 'slug' => 'jantung-sehat']);
        $fakeImg = UploadedFile::fake()->image('article-heart.jpg', 1200, 800);

        // Store
        $storeResponse = $this->actingAs($this->adminUser)->post(route('admin.articles.store'), [
            'title' => 'Pola Hidup Sehat untuk Menjaga Tekanan Darah Stabil',
            'category_id' => $cat->id,
            'excerpt' => 'Panduan lengkap asupan gizi dan olahraga ringan.',
            'content' => 'Tekanan darah tinggi atau hipertensi dapat dicegah dengan mengontrol asupan garam...',
            'status' => 'PUBLISHED',
            'featured_image' => $fakeImg,
        ]);
        $storeResponse->assertRedirect(route('admin.articles.index'));

        $article = Article::where('title', 'Pola Hidup Sehat untuk Menjaga Tekanan Darah Stabil')->first();
        $this->assertNotNull($article);
        $this->assertNotNull($article->featured_image);
        Storage::disk('public')->assertExists($article->featured_image);
        $this->assertStringContainsString('storage/', $article->featured_image_url);

        // Delete
        $deleteResponse = $this->actingAs($this->adminUser)->delete(route('admin.articles.destroy', $article));
        $deleteResponse->assertRedirect(route('admin.articles.index'));
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    }

    public function test_admin_can_update_web_settings_and_branding(): void
    {
        Storage::fake('public');
        $fakeLogo = UploadedFile::fake()->image('logo-neos.png', 300, 300);
        $fakeExterior = UploadedFile::fake()->image('exterior-building.jpg', 1200, 800);

        $response = $this->actingAs($this->adminUser)->post(route('admin.web-settings.update'), [
            'hospital_name' => 'NEOS HOSPITAL JAKARTA PUSAT',
            'hospital_tagline' => 'Pusat Keunggulan Medis Paripurna',
            'primary_color' => '#0f766e',
            'hospital_phone' => '(021) 777-8899',
            'hospital_whatsapp' => '081299998888',
            'hospital_email' => 'contact@neoshospital.com',
            'hospital_address' => 'Jl. Kesehatan Raya No. 99, Jakarta',
            'emergency_phone' => '(021) 119-0000',
            'default_consultation_fee' => 175000,
            'logo' => $fakeLogo,
            'exterior_image' => $fakeExterior,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals('NEOS HOSPITAL JAKARTA PUSAT', Setting::get('hospital_name'));
        $this->assertEquals('(021) 119-0000', Setting::get('emergency_phone'));
        $this->assertNotNull(Setting::getLogoUrl());
        $this->assertNotNull(Setting::getExteriorImageUrl());
    }

    public function test_admin_can_upload_doctor_photo(): void
    {
        Storage::fake('public');
        $clinic = Clinic::create([
            'name' => 'Poli Jantung',
            'slug' => 'poli-jantung',
            'code' => 'KRD',
            'queue_prefix' => 'B',
            'is_active' => true,
        ]);
        $fakeDocPhoto = UploadedFile::fake()->image('dr-spesialis.jpg', 600, 600);

        $response = $this->actingAs($this->adminUser)->post(route('admin.doctors.store'), [
            'name' => 'dr. Hendra Wijaya, Sp.JP',
            'username' => 'dr_hendra',
            'email' => 'dr.hendra@neoshospital.com',
            'password' => 'secret12345',
            'phone' => '081234567891',
            'clinic_id' => $clinic->id,
            'specialization' => 'Spesialis Jantung & Pembuluh Darah',
            'license_number' => 'SIP-JP-889900',
            'status' => 'ACTIVE',
            'photo' => $fakeDocPhoto,
        ]);

        $response->assertRedirect(route('admin.doctors.index'));
        $doctor = Doctor::where('license_number', 'SIP-JP-889900')->first();
        $this->assertNotNull($doctor);
        $this->assertNotNull($doctor->photo);
        Storage::disk('public')->assertExists($doctor->photo);
        $this->assertStringContainsString('storage/', $doctor->photo_url);
    }

    public function test_queue_display_screen_and_active_api_endpoint(): void
    {
        $clinic = Clinic::create([
            'name' => 'Poliklinik Penyakit Dalam',
            'slug' => 'poli-penyakit-dalam',
            'code' => 'INT',
            'queue_prefix' => 'C',
            'is_active' => true,
        ]);

        // 1. Web View
        $viewResponse = $this->get(route('display.queues'));
        $viewResponse->assertStatus(200);
        $viewResponse->assertSee('Layar Informasi Antrean');

        // 2. Active API
        $apiResponse = $this->get(route('api.queues.active'));
        $apiResponse->assertStatus(200);
        $apiResponse->assertJsonStructure([
            'status',
            'server_time',
            'server_date',
            'clinics',
        ]);
    }

    public function test_icd10_autocomplete_search(): void
    {
        $response = $this->get(route('api.icd10.search', ['q' => 'hipertensi']));
        $response->assertStatus(200);
        $data = $response->json();
        $this->assertNotEmpty($data);
        $this->assertEquals('I10', $data[0]['code']);
    }

    public function test_whatsapp_notification_simulator_dispatches_cleanly(): void
    {
        $clinic = Clinic::create([
            'name' => 'Poli Umum',
            'slug' => 'poli-umum',
            'code' => 'GEN',
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);

        $docUser = User::create([
            'name' => 'dr. Sarah Wijaya',
            'username' => 'dr_sarah_wa',
            'email' => 'dr.sarah.wa@neoshospital.com',
            'password' => \Illuminate\Support\Facades\Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Sarah Wijaya',
            'license_number' => 'SIP-54321/2026',
            'specialization' => 'Dokter Umum',
            'status' => 'ACTIVE',
        ]);

        $patientUser = User::create([
            'name' => 'Pasien Dewi',
            'username' => 'pasiendewi_wa',
            'email' => 'dewi.wa@example.com',
            'password' => \Illuminate\Support\Facades\Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'patient_number' => 'RM-2026-000089',
            'nik' => '3201019999990002',
            'full_name' => 'Dewi Lestari',
            'date_of_birth' => '1995-08-17',
            'gender' => 'P',
            'blood_type' => 'O',
            'address' => 'Jl. Mawar Indah No. 5',
            'phone' => '081299998888',
        ]);

        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '09:00:00',
            'queue_number' => 'A-001',
            'complaint' => 'Pemeriksaan tensi rutin berkala',
            'booking_code' => 'BK-WA-TEST',
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        $result = WhatsAppNotificationService::sendBookingConfirmation($appointment);
        $this->assertTrue($result['success']);
        $this->assertEquals('APPOINTMENT_CONFIRMED', $result['event']);
        $this->assertStringContainsString('BK-WA-TEST', $result['message']);
    }
}
