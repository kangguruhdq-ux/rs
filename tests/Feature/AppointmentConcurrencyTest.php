<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\User;
use App\Services\AppointmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class AppointmentConcurrencyTest extends TestCase
{
    use RefreshDatabase;

    private User $patient1User;
    private Patient $patient1;

    private User $patient2User;
    private Patient $patient2;

    private Doctor $doctor;
    private Clinic $clinic;
    private DoctorSchedule $schedule;
    private AppointmentService $appointmentService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->appointmentService = app(AppointmentService::class);

        $this->clinic = Clinic::create([
            'name' => 'Poli Jantung & Pembuluh Darah',
            'slug' => 'poli-jantung',
            'code' => 'CRD',
            'queue_prefix' => 'J',
            'is_active' => true,
        ]);

        $docUser = User::create([
            'name' => 'dr. Hendra Pratama, Sp.JP',
            'username' => 'dr_hendra',
            'email' => 'dr.hendra@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $docUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Hendra Pratama, Sp.JP',
            'license_number' => 'SIP-77777/2026',
            'specialization' => 'Spesialis Jantung',
            'status' => 'ACTIVE',
        ]);

        $todayDayOfWeek = now()->dayOfWeek;
        $this->schedule = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => $todayDayOfWeek,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'slot_duration_minutes' => 30,
            'quota' => 2, // Quota limited to 2
            'status' => 'ACTIVE',
        ]);

        // Patient 1
        $this->patient1User = User::create([
            'name' => 'Pasien Satu',
            'username' => 'pasien1',
            'email' => 'pasien1@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patient1 = Patient::create([
            'user_id' => $this->patient1User->id,
            'patient_number' => 'RM-2026-000101',
            'nik' => '3201010000000101',
            'full_name' => 'Pasien Satu',
            'date_of_birth' => '1988-03-10',
            'gender' => 'L',
            'blood_type' => 'B',
            'address' => 'Jl. Jantung Sehat No. 1',
            'phone' => '081211111111',
        ]);

        // Patient 2
        $this->patient2User = User::create([
            'name' => 'Pasien Dua',
            'username' => 'pasien2',
            'email' => 'pasien2@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patient2 = Patient::create([
            'user_id' => $this->patient2User->id,
            'patient_number' => 'RM-2026-000102',
            'nik' => '3201010000000102',
            'full_name' => 'Pasien Dua',
            'date_of_birth' => '1991-07-20',
            'gender' => 'P',
            'blood_type' => 'AB',
            'address' => 'Jl. Jantung Sehat No. 2',
            'phone' => '081222222222',
        ]);
    }

    public function test_same_slot_cannot_be_booked_twice_by_different_patients(): void
    {
        $today = now()->toDateString();
        $payload1 = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '09:00:00',
            'complaint' => 'Nyeri dada sebelah kiri saat beraktivitas berat.',
        ];

        // Patient 1 books slot 09:00
        $response1 = $this->actingAs($this->patient1User)->post('/patient/appointments', $payload1);
        $response1->assertSessionHasNoErrors();

        $this->assertDatabaseCount('appointments', 1);
        $expectedSlotLockKey = "DOC_{$this->doctor->id}_{$today}_09:00";
        $this->assertDatabaseHas('appointments', [
            'patient_id' => $this->patient1->id,
            'slot_lock_key' => $expectedSlotLockKey,
            'status' => Appointment::STATUS_CONFIRMED,
        ]);

        // Patient 2 attempts to book the EXACT SAME doctor, date, and 09:00 slot
        $payload2 = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '09:00:00',
            'complaint' => 'Detak jantung berdebar kencang tanpa henti.',
        ];

        $response2 = $this->actingAs($this->patient2User)->post('/patient/appointments', $payload2);

        // System catches slot conflict and redirects back with error
        $response2->assertSessionHasErrors('booking');

        // Verify still exactly 1 appointment exists
        $this->assertDatabaseCount('appointments', 1);
        $this->assertEquals(1, Appointment::where('slot_lock_key', $expectedSlotLockKey)->count());
    }

    public function test_booking_fails_when_doctor_daily_quota_is_exhausted(): void
    {
        $today = now()->toDateString();

        // 1. Patient 1 takes slot 09:00 (1/2)
        $this->appointmentService->createAppointment([
            'patient_id' => $this->patient1->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '09:00:00',
            'complaint' => 'Keluhan pertama',
        ], $this->patient1User);

        // 2. Patient 2 takes slot 09:30 (2/2 - quota full)
        $this->appointmentService->createAppointment([
            'patient_id' => $this->patient2->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '09:30:00',
            'complaint' => 'Keluhan kedua',
        ], $this->patient2User);

        $this->assertDatabaseCount('appointments', 2);

        // 3. A 3rd patient attempts to book slot 10:00 -> should throw RuntimeException due to quota
        $patient3User = User::create([
            'name' => 'Pasien Tiga',
            'username' => 'pasien3',
            'email' => 'pasien3@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);
        $patient3 = Patient::create([
            'user_id' => $patient3User->id,
            'patient_number' => 'RM-2026-000103',
            'nik' => '3201010000000103',
            'full_name' => 'Pasien Tiga',
            'date_of_birth' => '1993-01-01',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Melati',
            'phone' => '081233333333',
        ]);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Kuota pendaftaran dokter (2 pasien) untuk tanggal {$today} telah penuh.");

        $this->appointmentService->createAppointment([
            'patient_id' => $patient3->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '10:00:00',
            'complaint' => 'Keluhan ketiga saat kuota penuh',
        ], $patient3User);
    }
}
