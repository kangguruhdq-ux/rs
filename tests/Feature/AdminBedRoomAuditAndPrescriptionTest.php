<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Queue;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminBedRoomAuditAndPrescriptionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Ward $ward;
    protected Room $room;
    protected Bed $bed;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
        ]);

        $this->ward = Ward::create([
            'name' => 'Bangsal Melati',
            'gender_policy' => 'ALL',
            'description' => 'Gedung A Lantai 2',
        ]);

        $this->room = Room::create([
            'ward_id' => $this->ward->id,
            'room_number' => '101',
            'room_class' => 'KELAS_1',
            'price_per_day' => 350000,
        ]);

        $this->bed = Bed::create([
            'room_id' => $this->room->id,
            'bed_number' => 'Bed 01',
            'status' => Bed::STATUS_AVAILABLE,
        ]);
    }

    protected function createClinic(string $name = 'Poli Umum'): Clinic
    {
        return Clinic::create([
            'name' => $name,
            'slug' => strtolower(str_replace(' ', '-', $name)),
            'code' => substr($name, 0, 3),
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);
    }

    protected function createDoctor(?Clinic $clinic = null): Doctor
    {
        $clinic = $clinic ?: $this->createClinic();
        $user = User::create([
            'name' => 'dr. Dokter Test',
            'username' => 'dr_test_' . uniqid(),
            'email' => 'dr_' . uniqid() . '@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        return Doctor::create([
            'user_id' => $user->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => 'DOC-' . rand(1000, 9999),
            'full_name' => 'dr. Dokter Test, Sp.A',
            'license_number' => 'SIP-' . rand(10000, 99999),
            'specialization' => 'Spesialis Anak',
            'status' => 'ACTIVE',
        ]);
    }

    protected function createPatient(): Patient
    {
        $user = User::create([
            'name' => 'Pasien Test',
            'username' => 'pasien_' . uniqid(),
            'email' => 'pasien_' . uniqid() . '@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $rm = 'RM-2026-' . rand(10000, 99999);
        return Patient::create([
            'user_id' => $user->id,
            'patient_number' => $rm,
            'medical_record_number' => $rm,
            'nik' => '320101' . rand(1000000000, 9999999999),
            'full_name' => 'Budi Santoso',
            'date_of_birth' => '1985-05-15',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Kesehatan No. 12',
            'phone' => '081234567890',
        ]);
    }

    public function test_admin_can_view_inpatient_and_crud_rooms(): void
    {
        // 1. Admin views inpatient page
        $res = $this->actingAs($this->admin)->get(route('admin.inpatient.index'));
        $res->assertStatus(200);
        $res->assertSee('Bangsal Melati');
        $res->assertSee('Kamar 101');
        $res->assertSee('Bed 01');

        // 2. Admin creates a new room
        $createRes = $this->actingAs($this->admin)->post(route('admin.inpatient.rooms.store'), [
            'ward_id' => $this->ward->id,
            'room_number' => '102',
            'room_class' => 'VIP',
            'price_per_day' => 600000,
        ]);
        $createRes->assertRedirect();
        $this->assertDatabaseHas('rooms', [
            'ward_id' => $this->ward->id,
            'room_number' => '102',
            'room_class' => 'VIP',
        ]);

        $newRoom = Room::where('room_number', '102')->first();

        // 3. Admin updates the room
        $updateRes = $this->actingAs($this->admin)->put(route('admin.inpatient.rooms.update', $newRoom), [
            'ward_id' => $this->ward->id,
            'room_number' => '102-A',
            'room_class' => 'VVIP',
            'price_per_day' => 950000,
        ]);
        $updateRes->assertRedirect();
        $this->assertDatabaseHas('rooms', [
            'id' => $newRoom->id,
            'room_number' => '102-A',
            'room_class' => 'VVIP',
        ]);

        // 4. Admin deletes the empty room
        $delRes = $this->actingAs($this->admin)->delete(route('admin.inpatient.rooms.destroy', $newRoom));
        $delRes->assertRedirect();
        $this->assertDatabaseMissing('rooms', ['id' => $newRoom->id]);
    }

    public function test_admin_can_crud_beds_and_change_status(): void
    {
        // 1. Create a bed
        $storeRes = $this->actingAs($this->admin)->post(route('admin.inpatient.beds.store'), [
            'room_id' => $this->room->id,
            'bed_number' => 'Bed 02',
            'status' => Bed::STATUS_AVAILABLE,
        ]);
        $storeRes->assertRedirect();
        $this->assertDatabaseHas('beds', [
            'room_id' => $this->room->id,
            'bed_number' => 'Bed 02',
        ]);

        $bed2 = Bed::where('room_id', $this->room->id)->where('bed_number', 'Bed 02')->first();

        // 2. Change bed status
        $statusRes = $this->actingAs($this->admin)->put(route('admin.inpatient.beds.status', $bed2), [
            'status' => Bed::STATUS_MAINTENANCE,
        ]);
        $statusRes->assertRedirect();
        $this->assertEquals(Bed::STATUS_MAINTENANCE, $bed2->fresh()->status);

        // 3. Update bed details
        $updateRes = $this->actingAs($this->admin)->put(route('admin.inpatient.beds.update', $bed2), [
            'room_id' => $this->room->id,
            'bed_number' => 'Bed 02-B',
            'status' => Bed::STATUS_AVAILABLE,
        ]);
        $updateRes->assertRedirect();
        $this->assertEquals('Bed 02-B', $bed2->fresh()->bed_number);

        // 4. Delete bed
        $delRes = $this->actingAs($this->admin)->delete(route('admin.inpatient.beds.destroy', $bed2));
        $delRes->assertRedirect();
        $this->assertDatabaseMissing('beds', ['id' => $bed2->id]);
    }

    public function test_cannot_delete_occupied_bed_or_room(): void
    {
        $patient = $this->createPatient();
        $doctor = $this->createDoctor();

        // Mark bed as OCCUPIED with admission
        $this->bed->update(['status' => Bed::STATUS_OCCUPIED]);
        Admission::create([
            'admission_number' => 'ADM-TEST-0001',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'bed_id' => $this->bed->id,
            'active_bed_lock' => 'BED_' . $this->bed->id,
            'admission_date' => now(),
            'diagnosis_initial' => 'Demam Berdarah',
            'status' => Admission::STATUS_ACTIVE,
        ]);

        // Attempt deleting bed
        $bedDelRes = $this->actingAs($this->admin)->delete(route('admin.inpatient.beds.destroy', $this->bed));
        $bedDelRes->assertSessionHasErrors('bed');
        $this->assertDatabaseHas('beds', ['id' => $this->bed->id]);

        // Attempt deleting room containing occupied bed
        $roomDelRes = $this->actingAs($this->admin)->delete(route('admin.inpatient.rooms.destroy', $this->room));
        $roomDelRes->assertSessionHasErrors('room');
        $this->assertDatabaseHas('rooms', ['id' => $this->room->id]);
    }

    public function test_prescription_code_accessor_and_view_rendering(): void
    {
        $pharmacyStaff = User::factory()->create(['role' => User::ROLE_PHARMACY]);
        $patient = $this->createPatient();
        $clinic = $this->createClinic();
        $doctor = $this->createDoctor($clinic);

        $appointment = Appointment::create([
            'booking_code' => 'BK-TEST-01',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'appointment_date' => date('Y-m-d'),
            'appointment_time' => '09:00',
            'queue_number' => 'A-001',
            'complaint' => 'Demam dan batuk',
            'status' => Appointment::STATUS_COMPLETED,
        ]);

        $medRecord = MedicalRecord::create([
            'appointment_id' => $appointment->id,
            'record_number' => 'RM-REC-001',
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'chief_complaint' => 'Demam sejak 3 hari',
            'diagnosis' => 'ISPA',
            'treatment' => 'Obat batuk',
            'visit_date' => now(),
        ]);

        $prescription = Prescription::create([
            'prescription_number' => 'RX-20260925-0042',
            'medical_record_id' => $medRecord->id,
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'status' => Prescription::STATUS_PENDING,
        ]);

        // Accessor test
        $this->assertEquals('RX-20260925-0042', $prescription->prescription_code);

        // View test on staff pharmacy index and dashboard
        $viewRes = $this->actingAs($pharmacyStaff)->get(route('staff.pharmacy.index'));
        $viewRes->assertStatus(200);
        $viewRes->assertSee('RX-20260925-0042');
        $viewRes->assertSee($patient->full_name);

        $dashRes = $this->actingAs($pharmacyStaff)->get(route('staff.pharmacy.dashboard'));
        $dashRes->assertStatus(200);

        $adminUser = User::factory()->create(['role' => 'ADMIN']);
        $adminRes = $this->actingAs($adminUser)->get(route('admin.pharmacy.index'));
        $adminRes->assertStatus(200);
    }

    public function test_track_web_activity_middleware_and_admin_audit_logs(): void
    {
        // 1. Any state-altering action is tracked by TrackWebActivity
        $res = $this->actingAs($this->admin)->post(route('admin.inpatient.wards.store'), [
            'name' => 'Bangsal Anggrek',
            'gender_policy' => 'FEMALE',
            'description' => 'Lantai 4',
        ]);
        $res->assertRedirect();

        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->admin->id,
            'action' => 'WARD_CREATED',
        ]);

        // 2. Admin can access audit logs page
        $auditRes = $this->actingAs($this->admin)->get(route('admin.audit.index'));
        $auditRes->assertStatus(200);
        $auditRes->assertSee('Jejak Audit Aktivitas');
        $auditRes->assertSee('WARD_CREATED');

        // 3. Admin can export audit logs
        $exportRes = $this->actingAs($this->admin)->get(route('admin.audit.export'));
        $exportRes->assertStatus(200);
        $exportRes->assertHeader('Content-Type', 'text/csv; charset=UTF-8');

        // 4. Admin can clear old logs
        $clearRes = $this->actingAs($this->admin)->post(route('admin.audit.clear'), [
            'mode' => 'all',
        ]);
        $clearRes->assertRedirect();
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'AUDIT_LOGS_PURGED',
        ]);
    }

    public function test_queue_crud_in_loket_registration(): void
    {
        $clinic = $this->createClinic('Poli Gigi');
        $doctor = $this->createDoctor($clinic);
        $patient = $this->createPatient();

        // 1. Store Walkin
        $walkinRes = $this->actingAs($this->admin)->post(route('admin.registration.walkin'), [
            'patient_id' => $patient->id,
            'clinic_id' => $clinic->id,
            'doctor_id' => $doctor->id,
            'complaint' => 'Sakit kepala dan batuk terus menerus',
        ]);
        $walkinRes->assertRedirect();

        $queue = Queue::where('clinic_id', $clinic->id)->first();
        $this->assertNotNull($queue);

        // 2. Call Queue
        $callRes = $this->actingAs($this->admin)->post(route('admin.registration.queues.call', $queue));
        $callRes->assertRedirect();
        $this->assertEquals(Queue::STATUS_CALLED, $queue->fresh()->status);

        // 3. Skip Queue
        $skipRes = $this->actingAs($this->admin)->post(route('admin.registration.queues.skip', $queue));
        $skipRes->assertRedirect();
        $this->assertEquals(Queue::STATUS_SKIPPED, $queue->fresh()->status);

        // 4. Update Queue (Admin can change status back to WAITING or SERVING)
        $updateRes = $this->actingAs($this->admin)->put(route('admin.registration.queues.update', $queue), [
            'status' => 'WAITING',
        ]);
        $updateRes->assertRedirect();
        $this->assertEquals(Queue::STATUS_WAITING, $queue->fresh()->status);

        // 5. Delete Queue
        $delRes = $this->actingAs($this->admin)->delete(route('admin.registration.queues.destroy', $queue));
        $delRes->assertRedirect();
        $this->assertEquals(Queue::STATUS_SKIPPED, $queue->fresh()->status);
        $this->assertEquals(Appointment::STATUS_CANCELLED, $queue->appointment->fresh()->status);
    }
}
