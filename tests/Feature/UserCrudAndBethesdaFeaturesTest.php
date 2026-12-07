<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\ContactMessage;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Clinic;
use App\Models\McuPackage;
use App\Models\User;
use App\Models\Ward;
use App\Models\Room;
use App\Models\Bed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudAndBethesdaFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected User $superAdmin;
    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::create([
            'name' => 'Super Admin Test',
            'username' => 'superadmin_test',
            'email' => 'superadmin@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_suspended' => false,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'username' => 'admin_test',
            'email' => 'admin@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_suspended' => false,
        ]);
    }

    public function test_superadmin_can_access_health_page_without_route_error(): void
    {
        $response = $this->actingAs($this->superAdmin)->get(route('superadmin.health.index'));
        $response->assertStatus(200);

        // Also test named route 'superadmin.health' directly
        $responseAlias = $this->actingAs($this->superAdmin)->get(route('superadmin.health'));
        $responseAlias->assertStatus(200);
    }

    public function test_superadmin_can_update_settings_via_put_request(): void
    {
        $payload = [
            'hospital_name' => 'NEOS HOSPITAL',
            'hospital_tagline' => 'Pelayanan Kesehatan Terpercaya, Modern, dan Berkeadaban',
            'hospital_description' => 'Rumah sakit rujukan terpercaya.',
            'primary_color' => '#0d9488',
            'default_consultation_fee' => '150000',
            'hospital_address' => 'Jl. Merdeka Sehat No. 128, Jakarta Pusat, DKI Jakarta 10110',
            'hospital_phone' => '(021) 555-0199',
            'hospital_email' => 'info@neoshospital.com',
            'emergency_phone' => '(021) 555-0119',
            'emergency_whatsapp' => '+628119119119',
        ];

        $response = $this->actingAs($this->superAdmin)->put('/superadmin/settings', $payload);
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertEquals('NEOS HOSPITAL', \App\Models\Setting::get('hospital_name'));
        $this->assertEquals('#0d9488', \App\Models\Setting::get('primary_color'));
    }

    public function test_superadmin_can_clear_audit_logs(): void
    {
        AuditLog::create([
            'user_id' => $this->admin->id,
            'action' => 'test_action',
            'auditable_type' => 'App\Models\User',
            'auditable_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'created_at' => now()->subDays(40),
        ]);

        $this->assertEquals(1, AuditLog::count());

        $response = $this->actingAs($this->superAdmin)->post(route('superadmin.audit.clear'), [
            'mode' => 'all',
        ]);

        $response->assertRedirect(route('superadmin.audit.index'));
        $response->assertSessionHas('success');

        // The newly created audit record documenting the purge action
        $this->assertEquals(1, AuditLog::where('action', 'AUDIT_LOGS_PURGED')->count());
    }

    public function test_superadmin_can_export_audit_logs_as_csv(): void
    {
        AuditLog::create([
            'user_id' => $this->admin->id,
            'action' => 'export_test_action',
            'auditable_type' => 'App\Models\User',
            'auditable_id' => $this->admin->id,
            'ip_address' => '127.0.0.1',
            'user_agent' => 'PHPUnit',
            'created_at' => now(),
        ]);

        $response = $this->actingAs($this->superAdmin)->get(route('superadmin.audit.export'));

        $response->assertStatus(200);
        $this->assertTrue(str_contains($response->headers->get('content-type'), 'text/csv'));
    }

    public function test_admin_can_view_users_list_and_stats(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.users.index'));
        $response->assertStatus(200);
        $response->assertSee('Admin Test');
        $response->assertSee('superadmin_test');
    }

    public function test_admin_can_create_a_new_user(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Staff Baru',
            'username' => 'staff_baru',
            'email' => 'staffbaru@example.com',
            'password' => 'Password123!',
            'role' => User::ROLE_REGISTRATION,
            'phone' => '081234567890',
            'is_suspended' => '0',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'username' => 'staff_baru',
            'email' => 'staffbaru@example.com',
            'role' => User::ROLE_REGISTRATION,
            'is_suspended' => 0,
        ]);
    }

    public function test_admin_can_update_existing_user(): void
    {
        $targetUser = User::create([
            'name' => 'Target Edit',
            'username' => 'target_edit',
            'email' => 'targetedit@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PHARMACY,
            'is_suspended' => false,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.users.update', $targetUser), [
            'name' => 'Target Updated',
            'username' => 'target_edit',
            'email' => 'targetedit@example.com',
            'role' => User::ROLE_LABORATORY,
            'phone' => '0899999999',
            'is_suspended' => '1',
            'suspension_reason' => 'Akun dinonaktifkan sementara',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'Target Updated',
            'role' => User::ROLE_LABORATORY,
            'is_suspended' => 1,
        ]);
    }

    public function test_admin_can_toggle_suspend_user(): void
    {
        $targetUser = User::create([
            'name' => 'User Suspend',
            'username' => 'user_suspend',
            'email' => 'usersuspend@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_REGISTRATION,
            'is_suspended' => false,
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.users.suspend', $targetUser));
        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $targetUser->id, 'is_suspended' => true]);

        $responseUnsuspend = $this->actingAs($this->admin)->patch(route('admin.users.suspend', $targetUser));
        $responseUnsuspend->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $targetUser->id, 'is_suspended' => false]);
    }

    public function test_admin_can_delete_user(): void
    {
        $targetUser = User::create([
            'name' => 'User Delete',
            'username' => 'user_delete',
            'email' => 'userdelete@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
            'is_suspended' => false,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.users.destroy', $targetUser));
        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $targetUser->id]);
    }

    public function test_admin_can_crud_mcu_packages(): void
    {
        // 1. Create
        $response = $this->actingAs($this->admin)->post(route('admin.mcu-packages.store'), [
            'name' => 'Paket Executive Gold',
            'category' => 'Executive',
            'price' => 1250000,
            'duration' => '3 Jam',
            'features' => "Pemeriksaan Dokter Spesialis\nEKG Jantung\nRontgen Thorax\nLaboratorium Lengkap",
            'is_popular' => '1',
            'is_active' => '1',
            'order' => 1,
        ]);

        $response->assertRedirect(route('admin.mcu-packages.index'));
        $package = McuPackage::where('name', 'Paket Executive Gold')->first();
        $this->assertNotNull($package);
        $this->assertEquals(1250000, $package->price);
        $this->assertCount(4, $package->features);

        // 2. Edit & Update
        $responseEdit = $this->actingAs($this->admin)->get(route('admin.mcu-packages.edit', $package));
        $responseEdit->assertStatus(200);

        $responseUpdate = $this->actingAs($this->admin)->put(route('admin.mcu-packages.update', $package), [
            'name' => 'Paket Executive Gold Plus',
            'category' => 'Executive',
            'price' => 1500000,
            'duration' => '4 Jam',
            'features' => "Pemeriksaan Dokter Spesialis\nEKG Jantung\nUSG Abdomen",
            'order' => 2,
        ]);
        $responseUpdate->assertRedirect(route('admin.mcu-packages.index'));
        $package->refresh();
        $this->assertEquals('Paket Executive Gold Plus', $package->name);
        $this->assertEquals(1500000, $package->price);

        // 3. Delete
        $responseDelete = $this->actingAs($this->admin)->delete(route('admin.mcu-packages.destroy', $package));
        $responseDelete->assertRedirect(route('admin.mcu-packages.index'));
        $this->assertDatabaseMissing('mcu_packages', ['id' => $package->id]);
    }

    public function test_admin_can_manage_contact_messages(): void
    {
        $message = ContactMessage::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '0812345678',
            'subject' => 'Pertanyaan Pelayanan Poliklinik',
            'message' => 'Apakah poli gigi buka pada hari Sabtu?',
            'status' => ContactMessage::STATUS_NEW,
        ]);

        // Index
        $response = $this->actingAs($this->admin)->get(route('admin.contact-messages.index'));
        $response->assertStatus(200);
        $response->assertSee('Budi Santoso');

        // Show (marks as read)
        $responseShow = $this->actingAs($this->admin)->get(route('admin.contact-messages.show', $message));
        $responseShow->assertStatus(200);
        $message->refresh();
        $this->assertEquals(ContactMessage::STATUS_READ, $message->status);

        // Reply
        $responseReply = $this->actingAs($this->admin)->post(route('admin.contact-messages.reply', $message), [
            'reply_notes' => 'Ya, Poli Gigi buka setiap hari Sabtu jam 08:00 - 12:00.',
        ]);
        $responseReply->assertRedirect();
        $message->refresh();
        $this->assertEquals(ContactMessage::STATUS_REPLIED, $message->status);
        $this->assertNotNull($message->replied_at);

        // Destroy
        $responseDelete = $this->actingAs($this->admin)->delete(route('admin.contact-messages.destroy', $message));
        $responseDelete->assertRedirect(route('admin.contact-messages.index'));
        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_public_pages_render_successfully(): void
    {
        // 1. MCU Catalog
        McuPackage::create([
            'name' => 'Paket Basic MCU',
            'category' => 'Umum',
            'price' => 350000,
            'features' => ['Darah Rutin', 'Urin Lengkap', 'Fisik Dokter'],
            'is_active' => true,
        ]);

        $responseMcu = $this->get(route('public.mcu'));
        $responseMcu->assertStatus(200);
        $responseMcu->assertSee('Paket Basic MCU');

        // 2. Bed Availability
        $ward = Ward::create([
            'name' => 'Paviliun Melati',
            'gender_policy' => 'ALL',
            'description' => 'Gedung rawat inap melati',
        ]);
        $room = Room::create([
            'ward_id' => $ward->id,
            'room_number' => 'M201',
            'room_class' => 'VIP',
            'price_per_day' => 750000,
        ]);
        Bed::create([
            'room_id' => $room->id,
            'bed_number' => 'M201-1',
            'status' => 'AVAILABLE',
        ]);

        $responseBed = $this->get(route('public.bed-availability'));
        $responseBed->assertStatus(200);
        $responseBed->assertSee('Kamar VIP');
        $responseBed->assertSee('Tersedia');

        // 3. Doctor Schedules
        $clinic = Clinic::create([
            'name' => 'Poliklinik Jantung',
            'code' => 'JNT',
            'slug' => 'poliklinik-jantung',
            'queue_prefix' => 'J',
            'consultation_duration' => 20,
            'is_active' => true,
        ]);
        $docUser = User::create([
            'name' => 'dr. Andreas Heart, Sp.JP',
            'username' => 'dr_andreas',
            'email' => 'andreas@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
            'is_suspended' => false,
        ]);
        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => 'DOC-JNT-001',
            'full_name' => 'dr. Andreas Heart, Sp.JP',
            'specialization' => 'Spesialis Jantung & Pembuluh Darah',
            'license_number' => 'SIP-JNT-001',
            'status' => 'ACTIVE',
        ]);
        DoctorSchedule::create([
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'day_of_week' => 1,
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'quota' => 20,
            'is_active' => true,
        ]);

        $responseSched = $this->get(route('public.schedules'));
        $responseSched->assertStatus(200);
        $responseSched->assertSee('dr. Andreas Heart, Sp.JP');
        $responseSched->assertSee('Poliklinik Jantung');
    }

    public function test_admin_can_delete_clinic_without_appointments(): void
    {
        $clinic = Clinic::create([
            'name' => 'Poli Mata Baru',
            'code' => 'MTA',
            'slug' => 'poli-mata-baru',
            'queue_prefix' => 'M',
            'consultation_duration' => 15,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.clinics.destroy', $clinic));
        $response->assertRedirect(route('admin.clinics.index'));
        $this->assertDatabaseMissing('clinics', ['id' => $clinic->id]);
    }

    public function test_admin_can_delete_doctor_schedule(): void
    {
        $clinic = Clinic::create([
            'name' => 'Poli THT',
            'code' => 'THT',
            'slug' => 'poli-tht',
            'queue_prefix' => 'T',
            'consultation_duration' => 15,
            'is_active' => true,
        ]);
        $docUser = User::create([
            'name' => 'dr. Budi THT, Sp.THT-KL',
            'username' => 'dr_buditht',
            'email' => 'buditht@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
            'is_suspended' => false,
        ]);
        $doctor = Doctor::create([
            'user_id' => $docUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => 'DOC-THT-001',
            'full_name' => 'dr. Budi THT, Sp.THT-KL',
            'specialization' => 'Spesialis THT',
            'license_number' => 'SIP-THT-001',
            'status' => 'ACTIVE',
        ]);
        $schedule = DoctorSchedule::create([
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'day_of_week' => 2,
            'start_time' => '09:00:00',
            'end_time' => '13:00:00',
            'quota' => 15,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.schedules.destroy', $schedule));
        $response->assertRedirect(route('admin.schedules.index'));
        $this->assertDatabaseMissing('doctor_schedules', ['id' => $schedule->id]);
    }

    public function test_admin_can_crud_hospital_agendas(): void
    {
        // 1. Store
        $responseStore = $this->actingAs($this->admin)->post(route('admin.agendas.store'), [
            'title' => 'Bakti Sosial & Donor Darah PMI',
            'category' => 'Donor Darah',
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'location' => 'Auditorium Lantai 2',
            'speaker' => 'PMI Cabang Utama',
            'quota' => 100,
            'is_free' => '1',
            'description' => 'Aksi donor darah berkala untuk pemenuhan stok lab dan darah transfusi rumah sakit.',
            'is_active' => '1',
        ]);

        $responseStore->assertRedirect(route('admin.agendas.index'));
        $this->assertDatabaseHas('hospital_agendas', [
            'title' => 'Bakti Sosial & Donor Darah PMI',
            'category' => 'Donor Darah',
        ]);

        $agenda = \App\Models\HospitalAgenda::where('title', 'Bakti Sosial & Donor Darah PMI')->first();

        // 2. Edit & Update
        $responseEdit = $this->actingAs($this->admin)->get(route('admin.agendas.edit', $agenda));
        $responseEdit->assertStatus(200);

        $responseUpdate = $this->actingAs($this->admin)->put(route('admin.agendas.update', $agenda), [
            'title' => 'Bakti Sosial & Donor Darah PMI Terpadu',
            'category' => 'Donor Darah',
            'event_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '08:30',
            'end_time' => '12:30',
            'location' => 'Auditorium Utama',
            'quota' => 120,
            'is_free' => '1',
            'description' => 'Deskripsi agenda terupdate.',
            'is_active' => '1',
        ]);
        $responseUpdate->assertRedirect(route('admin.agendas.index'));
        $agenda->refresh();
        $this->assertEquals('Bakti Sosial & Donor Darah PMI Terpadu', $agenda->title);
        $this->assertEquals(120, $agenda->quota);

        // 3. Destroy
        $responseDelete = $this->actingAs($this->admin)->delete(route('admin.agendas.destroy', $agenda));
        $responseDelete->assertRedirect(route('admin.agendas.index'));
        $this->assertDatabaseMissing('hospital_agendas', ['id' => $agenda->id]);
    }

    public function test_admin_can_crud_insurance_partners(): void
    {
        // 1. Store
        $responseStore = $this->actingAs($this->admin)->post(route('admin.partners.store'), [
            'name' => 'Asuransi Sehat Utama',
            'type' => 'ASURANSI',
            'claim_system' => 'Cashless',
            'contact_number' => '021-12345678',
            'website' => 'https://sehatutama.com',
            'description' => 'Mencakup rawat jalan spesialis dan rawat inap kelas VIP.',
            'sort_order' => 5,
            'is_active' => '1',
        ]);

        $responseStore->assertRedirect(route('admin.partners.index'));
        $this->assertDatabaseHas('insurance_partners', [
            'name' => 'Asuransi Sehat Utama',
            'type' => 'ASURANSI',
            'claim_system' => 'Cashless',
        ]);

        $partner = \App\Models\InsurancePartner::where('name', 'Asuransi Sehat Utama')->first();

        // 2. Edit & Update
        $responseEdit = $this->actingAs($this->admin)->get(route('admin.partners.edit', $partner));
        $responseEdit->assertStatus(200);

        $responseUpdate = $this->actingAs($this->admin)->put(route('admin.partners.update', $partner), [
            'name' => 'Asuransi Sehat Utama Prima',
            'type' => 'KORPORASI',
            'claim_system' => 'Cashless & Reimbursement',
            'sort_order' => 1,
            'is_active' => '1',
        ]);
        $responseUpdate->assertRedirect(route('admin.partners.index'));
        $partner->refresh();
        $this->assertEquals('Asuransi Sehat Utama Prima', $partner->name);
        $this->assertEquals('KORPORASI', $partner->type);
        $this->assertEquals('Cashless & Reimbursement', $partner->claim_system);

        // 3. Destroy
        $responseDelete = $this->actingAs($this->admin)->delete(route('admin.partners.destroy', $partner));
        $responseDelete->assertRedirect(route('admin.partners.index'));
        $this->assertDatabaseMissing('insurance_partners', ['id' => $partner->id]);
    }

    public function test_all_bethesda_inspired_public_pages_and_api(): void
    {
        // Setup Agenda
        $agenda = \App\Models\HospitalAgenda::create([
            'title' => 'Webinar Pencegahan Stroke Usia Muda',
            'slug' => 'webinar-pencegahan-stroke-usia-muda',
            'category' => 'Webinar Medis',
            'event_date' => now()->addDays(10),
            'start_time' => '10:00',
            'end_time' => '12:00',
            'location' => 'Zoom Cloud Meeting',
            'speaker' => 'dr. Spesialis Neurologi',
            'quota' => 200,
            'is_free' => true,
            'description' => 'Seminar virtual mengenai gejala awal stroke dan pencegahannya.',
            'is_active' => true,
        ]);

        // Setup Partner
        \App\Models\InsurancePartner::create([
            'name' => 'BPJS Kesehatan',
            'type' => 'BPJS',
            'claim_system' => 'Cashless',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        // Setup Medicine
        \App\Models\Medicine::create([
            'sku' => 'MED-TST-001',
            'name' => 'Paracetamol 500mg',
            'category' => 'Analgesik & Antipiretik',
            'unit' => 'Tablet',
            'price' => 5000,
            'stock' => 100,
            'minimum_stock' => 10,
            'is_active' => true,
        ]);

        // 1. Homepage
        $resHome = $this->get(route('home'));
        $resHome->assertStatus(200);
        $resHome->assertSee('Center of Excellence');
        $resHome->assertSee('Webinar Pencegahan Stroke');
        $resHome->assertSee('BPJS Kesehatan');

        // 2. Sejarah RS
        $resHist = $this->get(route('history'));
        $resHist->assertStatus(200);
        $resHist->assertSee('Kilas Sejarah Pendirian');

        // 3. Center of Excellence
        $resExcel = $this->get(route('center-of-excellence'));
        $resExcel->assertStatus(200);
        $resExcel->assertSee('Pusat Jantung', false);
        $resExcel->assertSee('Stroke Center', false);

        // 4. Katalog Obat (PIO)
        $resMeds = $this->get(route('medicines.index'));
        $resMeds->assertStatus(200);
        $resMeds->assertSee('Paracetamol 500mg');

        // 5. Agenda & Kegiatan
        $resAgendas = $this->get(route('agendas.index'));
        $resAgendas->assertStatus(200);
        $resAgendas->assertSee('Webinar Pencegahan Stroke Usia Muda');

        // 6. Agenda Detail
        $resAgendaDetail = $this->get(route('agendas.show', $agenda->slug));
        $resAgendaDetail->assertStatus(200);
        $resAgendaDetail->assertSee('Webinar Pencegahan Stroke Usia Muda');

        // 7. Tata Tertib & Jam Besuk
        $resVisit = $this->get(route('visiting-hours'));
        $resVisit->assertStatus(200);
        $resVisit->assertSee('Jadwal Kunjungan Pasien', false);

        // 8. Alur Pelayanan Pasien
        $resFlow = $this->get(route('patient-flow'));
        $resFlow->assertStatus(200);
        $resFlow->assertSee('Alur Pelayanan', false);

        // 9. Rekanan Asuransi & BPJS
        $resPartners = $this->get(route('partners.index'));
        $resPartners->assertStatus(200);
        $resPartners->assertSee('BPJS Kesehatan');

        // 10. Global Search API Endpoint
        $resSearch = $this->get('/api/search/global?q=Paracetamol');
        $resSearch->assertStatus(200);
        $resSearch->assertJsonStructure([
            'doctors',
            'clinics',
            'medicines',
            'mcu',
            'articles',
        ]);
        $json = $resSearch->json();
        $this->assertNotEmpty($json['medicines']);
        $this->assertEquals('Paracetamol 500mg', $json['medicines'][0]['title']);
    }
}
