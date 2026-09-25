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
}
