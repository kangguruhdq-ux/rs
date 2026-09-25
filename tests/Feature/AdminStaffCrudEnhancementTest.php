<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminStaffCrudEnhancementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $patientUser;
    protected Patient $patient;
    protected Clinic $clinic;
    protected Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Test',
            'username' => 'admin_test',
            'email' => 'admin_crud@example.com',
            'password' => Hash::make('Secret123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->clinic = Clinic::create([
            'name' => 'Poli Penyakit Dalam',
            'code' => 'INT',
            'slug' => 'poli-penyakit-dalam',
            'queue_prefix' => 'A',
            'consultation_duration' => 15,
            'is_active' => true,
        ]);

        $doctorUser = User::create([
            'name' => 'dr. Specialist, Sp.PD',
            'username' => 'dr_specialist',
            'email' => 'doctor_crud@example.com',
            'password' => Hash::make('Secret123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => 'DOC-001',
            'full_name' => 'dr. Specialist, Sp.PD',
            'specialization' => 'Spesialis Penyakit Dalam',
            'license_number' => 'SIP-12345',
            'status' => 'ACTIVE',
        ]);

        $this->patientUser = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi_santoso',
            'email' => 'budi_crud@example.com',
            'password' => Hash::make('Secret123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patient = Patient::create([
            'user_id' => $this->patientUser->id,
            'patient_number' => 'RM-2026-0001',
            'nik' => '3171012345670001',
            'full_name' => 'Budi Santoso',
            'date_of_birth' => '1990-05-15',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Merdeka No. 10 Jakarta',
            'phone' => '081234567890',
        ]);
    }

    public function test_staff_registration_index_is_accessible_without_route_not_found(): void
    {
        $response = $this->actingAs($this->admin)->get(route('staff.registration.index'));
        $response->assertStatus(200);
        $response->assertSee('Semua Poliklinik');
    }

    public function test_admin_can_edit_update_and_delete_patient(): void
    {
        // 1. Edit view
        $editResponse = $this->actingAs($this->admin)->get(route('admin.patients.edit', $this->patient));
        $editResponse->assertStatus(200);

        // 2. Update patient
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.patients.update', $this->patient), [
            'name' => 'Budi Santoso Updated',
            'nik' => '3171012345670001',
            'email' => 'budi_updated@example.com',
            'phone' => '081299998888',
            'date_of_birth' => '1990-05-15',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Sudirman No. 5 Jakarta',
        ]);
        $updateResponse->assertRedirect(route('admin.patients.show', $this->patient));
        $this->assertDatabaseHas('patients', [
            'id' => $this->patient->id,
            'full_name' => 'Budi Santoso Updated',
        ]);

        // 3. Delete patient (soft delete)
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.patients.destroy', $this->patient));
        $deleteResponse->assertRedirect(route('admin.patients.index'));
        $this->assertSoftDeleted('patients', ['id' => $this->patient->id]);
    }

    public function test_admin_and_patient_can_delete_appointment_history(): void
    {
        $appointment = Appointment::create([
            'booking_code' => 'BOOK-TEST-001',
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'appointment_date' => now()->toDateString(),
            'appointment_time' => '10:00:00',
            'slot_lock_key' => 'LOCK-001',
            'queue_number' => 'A-001',
            'queue_index' => 1,
            'complaint' => 'Demam tinggi 3 hari',
            'status' => Appointment::STATUS_CANCELLED,
        ]);

        // Patient can delete their cancelled appointment
        $patientResponse = $this->actingAs($this->patientUser)->delete(route('patient.appointments.destroy', $appointment));
        $patientResponse->assertRedirect(route('patient.appointments.index'));
        $this->assertSoftDeleted('appointments', ['id' => $appointment->id]);

        // Restore for admin delete test
        $appointment->restore();

        // Admin can delete appointment
        $adminResponse = $this->actingAs($this->admin)->delete(route('admin.appointments.destroy', $appointment));
        $adminResponse->assertRedirect(route('admin.appointments.index'));
        $this->assertSoftDeleted('appointments', ['id' => $appointment->id]);
    }

    public function test_admin_can_cancel_and_delete_invoice(): void
    {
        $invoice = Invoice::create([
            'invoice_number' => 'INV-TEST-001',
            'patient_id' => $this->patient->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(7)->toDateString(),
            'subtotal' => 150000,
            'discount' => 0,
            'tax' => 0,
            'total_amount' => 150000,
            'paid_amount' => 0,
            'status' => Invoice::STATUS_ISSUED,
        ]);

        // Cancel invoice
        $cancelResponse = $this->actingAs($this->admin)->post(route('admin.billing.invoices.cancel', $invoice));
        $cancelResponse->assertSessionHas('success');
        $this->assertEquals(Invoice::STATUS_CANCELLED, $invoice->fresh()->status);

        // Delete invoice
        $deleteResponse = $this->actingAs($this->admin)->delete(route('admin.billing.invoices.destroy', $invoice));
        $deleteResponse->assertRedirect(route('admin.billing.index'));
        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }

    public function test_admin_can_manage_inpatient_beds_with_put_status_and_crud(): void
    {
        $ward = Ward::create([
            'name' => 'Bangsal Melati',
            'code' => 'MLT',
            'class' => 'VIP',
            'floor_location' => 'Lantai 3',
        ]);

        $room = Room::create([
            'ward_id' => $ward->id,
            'room_number' => '301',
            'gender_policy' => 'ALL',
            'base_rate' => 500000,
        ]);

        // 1. Admin adds bed
        $storeBedResponse = $this->actingAs($this->admin)->post(route('admin.inpatient.beds.store'), [
            'room_id' => $room->id,
            'bed_number' => '01',
            'daily_rate' => 500000,
        ]);
        $storeBedResponse->assertSessionHas('success');
        $bed = Bed::where('room_id', $room->id)->where('bed_number', '01')->first();
        $this->assertNotNull($bed);

        // 2. Admin updates status via PUT
        $putResponse = $this->actingAs($this->admin)->put(route('admin.inpatient.beds.status', $bed), [
            'status' => Bed::STATUS_MAINTENANCE,
        ]);
        $putResponse->assertSessionHas('success');
        $this->assertEquals(Bed::STATUS_MAINTENANCE, $bed->fresh()->status);

        // 3. Admin deletes bed
        $deleteBedResponse = $this->actingAs($this->admin)->delete(route('admin.inpatient.beds.destroy', $bed));
        $deleteBedResponse->assertSessionHas('success');
        $this->assertDatabaseMissing('beds', ['id' => $bed->id]);
    }
}
