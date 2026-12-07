<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Queue;
use App\Models\QuotaRequest;
use App\Models\User;
use App\Services\QueueService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HospitalHardeningAndWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function createHospitalSetup(): array
    {
        $adminUser = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $doctorUser = User::factory()->create(['role' => User::ROLE_DOCTOR]);
        $staffUser = User::factory()->create(['role' => User::ROLE_REGISTRATION]);
        $cashierUser = User::factory()->create(['role' => User::ROLE_CASHIER]);

        $clinic = Clinic::create([
            'name' => 'Klinik Bedah Umum',
            'slug' => 'bedah-umum',
            'code' => 'BDH',
            'queue_prefix' => 'B',
            'description' => 'Spesialis Bedah Umum',
            'is_active' => true,
        ]);

        $doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => 'DOC-BDH-001',
            'full_name' => 'dr. Pudji Sri Rasmiati, Sp.B',
            'specialization' => 'Spesialis Bedah',
            'license_number' => 'SIP-BDH-001',
            'status' => 'ACTIVE',
        ]);

        $schedule = DoctorSchedule::create([
            'doctor_id' => $doctor->id,
            'clinic_id' => $clinic->id,
            'day_of_week' => (int) date('w'),
            'start_time' => '08:00',
            'end_time' => '12:00',
            'consultation_duration' => 15,
            'quota' => 5,
            'status' => 'ACTIVE',
        ]);

        $patientUser = User::factory()->create(['role' => User::ROLE_PATIENT]);
        $patient = Patient::create([
            'user_id' => $patientUser->id,
            'patient_number' => 'RM-2026-0001',
            'nik' => '3201234567890001',
            'full_name' => 'Budi Santoso',
            'gender' => 'L',
            'date_of_birth' => '1955-05-15',
            'address' => 'Jl. Kenanga No. 10',
            'phone' => '08123456789',
        ]);

        return compact('adminUser', 'doctorUser', 'staffUser', 'cashierUser', 'patientUser', 'clinic', 'doctor', 'schedule', 'patient');
    }

    public function test_staff_can_submit_quota_request_and_doctor_can_approve(): void
    {
        $data = $this->createHospitalSetup();

        // 1. Staff submits quota request
        $response = $this->actingAs($data['staffUser'])->post(
            route('staff.registration.schedules.request-quota', $data['schedule']),
            [
                'additional_quota' => 3,
                'reason' => 'Banyak pasien lansia belum terlayani',
            ]
        );
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $quotaRequest = QuotaRequest::latest()->first();
        $this->assertNotNull($quotaRequest);
        $this->assertEquals(QuotaRequest::STATUS_PENDING, $quotaRequest->status);
        $this->assertEquals(5, $quotaRequest->old_quota);
        $this->assertEquals(3, $quotaRequest->additional_quota);
        $this->assertEquals(8, $quotaRequest->new_quota);

        // 2. Doctor approves quota request
        $approveResponse = $this->actingAs($data['doctorUser'])->post(
            route('doctor.quota-requests.approve', $quotaRequest)
        );
        $approveResponse->assertRedirect();
        $approveResponse->assertSessionHas('success');

        $quotaRequest->refresh();
        $this->assertEquals(QuotaRequest::STATUS_APPROVED, $quotaRequest->status);
        $this->assertEquals($data['doctorUser']->id, $quotaRequest->approved_by);

        // Schedule quota incremented
        $data['schedule']->refresh();
        $this->assertEquals(8, $data['schedule']->quota);

        // Requester received notification
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $data['staffUser']->id,
        ]);

        // Audit log exists
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'QUOTA_REQUEST_APPROVED',
            'user_id' => $data['doctorUser']->id,
        ]);
    }

    public function test_doctor_cannot_self_approve_if_they_were_requester_without_admin_role(): void
    {
        $data = $this->createHospitalSetup();

        $quotaRequest = QuotaRequest::create([
            'doctor_schedule_id' => $data['schedule']->id,
            'doctor_id' => $data['doctor']->id,
            'clinic_id' => $data['clinic']->id,
            'request_date' => date('Y-m-d'),
            'requested_by' => $data['doctorUser']->id, // Doctor requested it themselves
            'reason' => 'Ingin tambah kuota sendiri',
            'old_quota' => 5,
            'additional_quota' => 2,
            'new_quota' => 7,
            'status' => QuotaRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($data['doctorUser'])->post(
            route('doctor.quota-requests.approve', $quotaRequest)
        );
        $response->assertSessionHasErrors(['quota']);

        $quotaRequest->refresh();
        $this->assertEquals(QuotaRequest::STATUS_PENDING, $quotaRequest->status);
    }

    public function test_doctor_can_reject_quota_request_with_reason(): void
    {
        $data = $this->createHospitalSetup();

        $quotaRequest = QuotaRequest::create([
            'doctor_schedule_id' => $data['schedule']->id,
            'doctor_id' => $data['doctor']->id,
            'clinic_id' => $data['clinic']->id,
            'request_date' => date('Y-m-d'),
            'requested_by' => $data['staffUser']->id,
            'reason' => 'Pasien tambahan',
            'old_quota' => 5,
            'additional_quota' => 2,
            'new_quota' => 7,
            'status' => QuotaRequest::STATUS_PENDING,
        ]);

        $response = $this->actingAs($data['doctorUser'])->post(
            route('doctor.quota-requests.reject', $quotaRequest),
            ['rejection_reason' => 'Waktu praktik sudah habis']
        );
        $response->assertRedirect();

        $quotaRequest->refresh();
        $this->assertEquals(QuotaRequest::STATUS_REJECTED, $quotaRequest->status);
        $this->assertEquals('Waktu praktik sudah habis', $quotaRequest->rejection_reason);

        // Schedule quota unchanged
        $data['schedule']->refresh();
        $this->assertEquals(5, $data['schedule']->quota);
    }

    public function test_queue_priority_ordering_calls_priority_patients_first(): void
    {
        $data = $this->createHospitalSetup();

        // Create Patient 2 (regular)
        $patient2User = User::factory()->create(['role' => User::ROLE_PATIENT]);
        $patient2 = Patient::create([
            'user_id' => $patient2User->id,
            'patient_number' => 'RM-2026-0002',
            'nik' => '3201234567890002',
            'full_name' => 'Siti Nurhaliza',
            'gender' => 'P',
            'date_of_birth' => '1995-01-01',
            'address' => 'Jl. Melati',
            'phone' => '08123456780',
        ]);

        $today = date('Y-m-d');

        // Regular appointment registered FIRST (seq: 1)
        $appRegular = Appointment::create([
            'booking_code' => 'REG-001',
            'patient_id' => $patient2->id,
            'doctor_id' => $data['doctor']->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_schedule_id' => $data['schedule']->id,
            'appointment_date' => $today,
            'appointment_time' => '08:00',
            'queue_number' => 'BDH-001',
            'complaint' => 'Pemeriksaan rutin',
            'status' => Appointment::STATUS_CHECKED_IN,
        ]);

        $queueRegular = Queue::create([
            'appointment_id' => $appRegular->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_id' => $data['doctor']->id,
            'queue_date' => $today,
            'queue_number' => 'BDH-001',
            'sequence' => 1,
            'status' => Queue::STATUS_WAITING,
        ]);

        // Priority appointment registered SECOND (seq: 2)
        $appPriority = Appointment::create([
            'booking_code' => 'PRIO-002',
            'patient_id' => $data['patient']->id,
            'doctor_id' => $data['doctor']->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_schedule_id' => $data['schedule']->id,
            'appointment_date' => $today,
            'appointment_time' => '08:15',
            'queue_number' => 'BDH-002',
            'complaint' => 'Nyeri perut akut',
            'status' => Appointment::STATUS_CHECKED_IN,
        ]);

        $queuePriority = Queue::create([
            'appointment_id' => $appPriority->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_id' => $data['doctor']->id,
            'queue_date' => $today,
            'queue_number' => 'BDH-002',
            'sequence' => 2,
            'status' => Queue::STATUS_WAITING,
        ]);

        // Staff marks queue 2 as Priority (GERIATRIC)
        $this->actingAs($data['staffUser'])->post(
            route('staff.registration.queues.priority', $queuePriority),
            [
                'priority_type' => Queue::PRIORITY_GERIATRIC,
                'priority_reason' => 'Pasien geriatri usia 71 tahun',
            ]
        );

        $queuePriority->refresh();
        $this->assertEquals(Queue::PRIORITY_GERIATRIC, $queuePriority->priority_type);
        $this->assertTrue($queuePriority->isPriority());

        // QueueService::callNext() must prioritize queuePriority over queueRegular
        $queueService = app(QueueService::class);
        $calledQueue = $queueService->callNext($data['clinic'], $data['doctor'], $data['staffUser']);

        $this->assertNotNull($calledQueue);
        // The priority patient (#BDH-002) should be called FIRST even though sequence was 2!
        $this->assertEquals($queuePriority->id, $calledQueue->id);
    }

    public function test_queue_can_be_marked_as_no_show_without_deletion(): void
    {
        $data = $this->createHospitalSetup();
        $today = date('Y-m-d');

        $app = Appointment::create([
            'booking_code' => 'NOSHOW-001',
            'patient_id' => $data['patient']->id,
            'doctor_id' => $data['doctor']->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_schedule_id' => $data['schedule']->id,
            'appointment_date' => $today,
            'appointment_time' => '08:00',
            'queue_number' => 'BDH-010',
            'complaint' => 'Konsultasi keluhan lambung',
            'status' => Appointment::STATUS_CHECKED_IN,
        ]);

        $queue = Queue::create([
            'appointment_id' => $app->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_id' => $data['doctor']->id,
            'queue_date' => $today,
            'queue_number' => 'BDH-010',
            'sequence' => 1,
            'status' => Queue::STATUS_WAITING,
        ]);

        $response = $this->actingAs($data['staffUser'])->post(
            route('staff.registration.queues.no-show', $queue),
            ['reason' => 'Pasien dipanggil 3 kali tidak hadir']
        );
        $response->assertRedirect();

        $queue->refresh();
        $app->refresh();

        // Queue and appointment marked as NO_SHOW, NOT deleted
        $this->assertEquals(Queue::STATUS_NO_SHOW, $queue->status);
        $this->assertEquals(Appointment::STATUS_NO_SHOW, $app->status);
        $this->assertNull($queue->deleted_at ?? null);
        $this->assertNull($app->deleted_at);

        // Audit log exists
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'QUEUE_MARKED_NO_SHOW',
        ]);
    }

    public function test_cashier_can_refund_payment_and_adjust_invoice_status(): void
    {
        $data = $this->createHospitalSetup();

        $invoice = Invoice::create([
            'invoice_number' => 'INV-TEST-001',
            'patient_id' => $data['patient']->id,
            'issue_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d'),
            'total_amount' => 300000,
            'paid_amount' => 300000,
            'status' => Invoice::STATUS_PAID,
            'created_by' => $data['cashierUser']->id,
        ]);

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'payment_number' => 'PAY-TEST-001',
            'receipt_number' => 'REC-TEST-001',
            'amount' => 300000,
            'payment_method' => 'CASH',
            'status' => Payment::STATUS_PAID,
            'payment_date' => now(),
            'recorded_by' => $data['cashierUser']->id,
        ]);

        // Process partial refund of Rp 100.000
        $response = $this->actingAs($data['cashierUser'])->post(
            route('staff.cashier.refund', $payment),
            [
                'refund_amount' => 100000,
                'refund_reason' => 'Kelebihan biaya tindakan',
            ]
        );
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment->refresh();
        $invoice->refresh();

        $this->assertEquals(100000, $payment->refund_amount);
        $this->assertEquals(Payment::STATUS_PAID, $payment->status); // Still partially paid
        $this->assertEquals(200000, $invoice->paid_amount);
        $this->assertEquals(Invoice::STATUS_PARTIALLY_PAID, $invoice->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'PAYMENT_REFUNDED',
            'user_id' => $data['cashierUser']->id,
        ]);
    }

    public function test_admin_can_mass_reschedule_appointments_and_notify_patients(): void
    {
        $data = $this->createHospitalSetup();
        $sourceDate = date('Y-m-d', strtotime('+1 day'));
        $targetDate = date('Y-m-d', strtotime('+3 days'));

        $app1 = Appointment::create([
            'booking_code' => 'RESCH-001',
            'patient_id' => $data['patient']->id,
            'doctor_id' => $data['doctor']->id,
            'clinic_id' => $data['clinic']->id,
            'doctor_schedule_id' => $data['schedule']->id,
            'appointment_date' => $sourceDate,
            'appointment_time' => '09:00',
            'queue_number' => 'BDH-005',
            'complaint' => 'Kontrol pasca operasi',
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        $response = $this->actingAs($data['adminUser'])->post(
            route('admin.schedules.mass-reschedule', $data['schedule']),
            [
                'source_date' => $sourceDate,
                'target_date' => $targetDate,
                'reason' => 'Dokter ada kegiatan operasi cito luar kota',
            ]
        );
        $response->assertRedirect();
        $response->assertSessionHas('success');

        $app1->refresh();
        $this->assertEquals($targetDate, $app1->appointment_date->format('Y-m-d'));

        // Patient received notification
        $this->assertDatabaseHas('notifications', [
            'notifiable_id' => $data['patientUser']->id,
        ]);

        // Audit log exists
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'APPOINTMENT_MASS_RESCHEDULED',
            'user_id' => $data['adminUser']->id,
        ]);
    }
}
