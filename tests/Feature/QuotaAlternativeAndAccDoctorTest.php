<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuotaAlternativeAndAccDoctorTest extends TestCase
{
    use RefreshDatabase;

    protected User $patientUser;
    protected Patient $patient;
    protected User $doctorUser;
    protected Doctor $doctor;
    protected User $staffUser;
    protected Clinic $clinic;
    protected DoctorSchedule $scheduleMonday;
    protected DoctorSchedule $scheduleTuesday;

    protected function setUp(): void
    {
        parent::setUp();

        $this->clinic = Clinic::create([
            'code' => 'POLI-BEDAH',
            'name' => 'Poliklinik Bedah Umum',
            'slug' => 'poliklinik-bedah-umum',
            'queue_prefix' => 'B',
            'is_active' => true,
        ]);

        $this->doctorUser = User::create([
            'name' => 'dr. Pudji Sp.B',
            'username' => 'drpudji',
            'email' => 'pudji@rumahsakit.test',
            'password' => bcrypt('password'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $this->doctorUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => 'DOC-BEDAH-01',
            'full_name' => 'dr. Pudji Sp.B',
            'specialization' => 'Spesialis Bedah Umum',
            'license_number' => 'SIP/123/2026',
            'education' => 'SpB, MPH',
            'status' => 'ACTIVE',
        ]);

        $this->patientUser = User::create([
            'name' => 'Pasien Tes',
            'username' => 'pasientes',
            'email' => 'pasien@rumahsakit.test',
            'password' => bcrypt('password'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patient = Patient::create([
            'user_id' => $this->patientUser->id,
            'patient_number' => 'RM-99001',
            'medical_record_number' => 'RM-99001',
            'full_name' => 'Pasien Tes',
            'nik' => '3201019900010001',
            'gender' => 'L',
            'date_of_birth' => '1990-01-01',
            'phone' => '08123456789',
            'address' => 'Jl. Merdeka No. 1',
        ]);

        $this->staffUser = User::create([
            'name' => 'Petugas Loket',
            'username' => 'loket1',
            'email' => 'loket@rumahsakit.test',
            'password' => bcrypt('password'),
            'role' => User::ROLE_REGISTRATION,
        ]);

        // Monday Schedule with quota 1
        $this->scheduleMonday = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => 1, // Senin
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'consultation_duration' => 15,
            'quota' => 1,
            'status' => 'ACTIVE',
        ]);

        // Tuesday Schedule with quota 5
        $this->scheduleTuesday = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => 2, // Selasa
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'consultation_duration' => 15,
            'quota' => 5,
            'status' => 'ACTIVE',
        ]);
    }

    public function test_when_quota_is_full_available_slots_endpoint_returns_alternative_dates(): void
    {
        // Find next Monday
        $nextMonday = Carbon::now()->next(Carbon::MONDAY);
        $dateStr = $nextMonday->format('Y-m-d');

        // Book 1 appointment on Monday to fill the quota of 1
        Appointment::create([
            'booking_code' => 'BOOK-TEST-01',
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'doctor_schedule_id' => $this->scheduleMonday->id,
            'appointment_date' => $dateStr,
            'appointment_time' => '11:00:00',
            'slot_lock_key' => "DOC_{$this->doctor->id}_{$dateStr}_11:00",
            'queue_number' => 'B-001',
            'queue_index' => 1,
            'complaint' => 'Kontrol pasca operasi',
            'status' => Appointment::STATUS_CONFIRMED,
            'created_by' => $this->patientUser->id,
        ]);

        // Patient checks slots for that full Monday
        $response = $this->actingAs($this->patientUser)->getJson(
            route('patient.appointments.available-slots', [
                'doctor_id' => $this->doctor->id,
                'clinic_id' => $this->clinic->id,
                'date' => $dateStr,
            ])
        );

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'quota' => 1,
            'booked_count' => 1,
            'quota_remaining' => 0,
            'quota_reached' => true,
        ]);

        // Verify alternative_dates includes next Tuesday
        $data = $response->json();
        $this->assertNotEmpty($data['alternative_dates']);
        $this->assertGreaterThanOrEqual(1, count($data['alternative_dates']));
        $this->assertEquals(5, $data['alternative_dates'][0]['quota_remaining']);
    }

    public function test_doctor_can_increase_schedule_quota_from_workstation(): void
    {
        $response = $this->actingAs($this->doctorUser)->post(
            route('doctor.schedules.increase-quota', $this->scheduleMonday),
            [
                'additional_quota' => 3,
                'notes' => 'ACC tambahan 3 pasien cito',
            ]
        );

        $response->assertRedirect();
        $this->scheduleMonday->refresh();
        $this->assertEquals(4, $this->scheduleMonday->quota);

        // Verify audit log recorded
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'DOCTOR_QUOTA_INCREASED',
            'user_id' => $this->doctorUser->id,
            'auditable_id' => $this->scheduleMonday->id,
        ]);
    }

    public function test_loket_staff_can_increase_schedule_quota_on_doctor_acc(): void
    {
        $response = $this->actingAs($this->staffUser)->post(
            route('staff.registration.schedules.increase-quota', $this->scheduleMonday),
            [
                'additional_quota' => 2,
                'acc_notes' => 'Disetujui dr. Pudji via telepon',
            ]
        );

        $response->assertRedirect();
        $this->scheduleMonday->refresh();
        $this->assertEquals(3, $this->scheduleMonday->quota);

        // Verify audit log recorded
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'SCHEDULE_QUOTA_INCREASED_BY_LOKET',
            'user_id' => $this->staffUser->id,
            'auditable_id' => $this->scheduleMonday->id,
        ]);
    }

    public function test_loket_walkin_registration_with_acc_doctor_bypasses_quota_and_increments_capacity(): void
    {
        $today = date('Y-m-d');
        $todayDayOfWeek = date('w');

        // Create a schedule for today with quota = 1
        $todaySchedule = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => $todayDayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '17:00:00',
            'consultation_duration' => 15,
            'quota' => 1,
            'status' => 'ACTIVE',
        ]);

        // Patient 1 fills quota
        Appointment::create([
            'booking_code' => 'BOOK-EXISTING',
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'doctor_schedule_id' => $todaySchedule->id,
            'appointment_date' => $today,
            'appointment_time' => '08:00:00',
            'slot_lock_key' => "DOC_{$this->doctor->id}_{$today}_08:00",
            'queue_number' => 'B-001',
            'queue_index' => 1,
            'complaint' => 'Pasien reguler',
            'status' => Appointment::STATUS_CONFIRMED,
            'created_by' => $this->staffUser->id,
        ]);

        // Second patient registered walkin by loket staff with ACC Dokter
        $patient2User = User::create([
            'name' => 'Pasien Darurat',
            'username' => 'pasiendarurat',
            'email' => 'darurat@rumahsakit.test',
            'password' => bcrypt('password'),
            'role' => User::ROLE_PATIENT,
        ]);
        $patient2 = Patient::create([
            'user_id' => $patient2User->id,
            'patient_number' => 'RM-99002',
            'medical_record_number' => 'RM-99002',
            'full_name' => 'Pasien Darurat',
            'nik' => '3201019900020002',
            'gender' => 'P',
            'date_of_birth' => '1995-05-05',
            'phone' => '08987654321',
            'address' => 'Jl. Sudirman No. 2',
        ]);

        $walkinResponse = $this->actingAs($this->staffUser)->post(
            route('staff.registration.walkin'),
            [
                'patient_id' => $patient2->id,
                'clinic_id' => $this->clinic->id,
                'doctor_id' => $this->doctor->id,
                'complaint' => 'Nyeri hebat pasca trauma',
                'acc_doctor' => 1,
                'acc_notes' => 'ACC dr. Pudji pasien darurat rujukan',
            ]
        );

        $walkinResponse->assertRedirect();
        $walkinResponse->assertSessionHas('success');

        // Check that appointment was created
        $newAppt = Appointment::where('patient_id', $patient2->id)->first();
        $this->assertNotNull($newAppt);
        $this->assertEquals(Appointment::STATUS_CHECKED_IN, $newAppt->status);

        // Check schedule quota was incremented
        $todaySchedule->refresh();
        $this->assertEquals(2, $todaySchedule->quota);

        // Check audit log
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'QUOTA_OVERRIDE_APPROVED',
            'user_id' => $this->staffUser->id,
        ]);
    }
}
