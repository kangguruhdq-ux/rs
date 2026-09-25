<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AppointmentBookingTest extends TestCase
{
    use RefreshDatabase;

    private User $patientUser;
    private Patient $patient;
    private Doctor $doctor;
    private Clinic $clinic;
    private DoctorSchedule $schedule;

    protected function setUp(): void
    {
        parent::setUp();

        $this->clinic = Clinic::create([
            'name' => 'Poli Umum',
            'slug' => 'poli-umum',
            'code' => 'GEN',
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);

        $docUser = User::create([
            'name' => 'dr. Sarah Wijaya',
            'username' => 'dr_sarah',
            'email' => 'dr.sarah@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $docUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Sarah Wijaya',
            'license_number' => 'SIP-54321/2026',
            'specialization' => 'Dokter Umum',
            'status' => 'ACTIVE',
        ]);

        // Schedule for every day of the week
        $todayDayOfWeek = now()->dayOfWeek;
        $this->schedule = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => $todayDayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'slot_duration_minutes' => 30,
            'quota' => 10,
            'status' => 'ACTIVE',
        ]);

        $this->patientUser = User::create([
            'name' => 'Pasien Dewi',
            'username' => 'pasiendewi',
            'email' => 'dewi@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patient = Patient::create([
            'user_id' => $this->patientUser->id,
            'patient_number' => 'RM-2026-000088',
            'nik' => '3201019999990001',
            'full_name' => 'Dewi Lestari',
            'date_of_birth' => '1995-08-17',
            'gender' => 'P',
            'blood_type' => 'O',
            'address' => 'Jl. Mawar Indah No. 5',
            'phone' => '081299998888',
        ]);
    }

    public function test_patient_can_view_appointment_booking_page(): void
    {
        $response = $this->actingAs($this->patientUser)->get('/patient/appointments/create');
        $response->assertStatus(200);
        $response->assertSee('Buat Janji Temu Poliklinik');
        $response->assertSee('Poli Umum');
    }

    public function test_patient_can_fetch_available_slots_via_ajax(): void
    {
        $today = now()->toDateString();
        $response = $this->actingAs($this->patientUser)->getJson("/patient/appointments/available-slots?doctor_id={$this->doctor->id}&clinic_id={$this->clinic->id}&date={$today}");

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true,
            'quota' => 10,
        ]);
    }

    public function test_patient_can_successfully_book_appointment(): void
    {
        $today = now()->toDateString();
        $payload = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '08:30:00',
            'complaint' => 'Demam dan batuk pilek sejak 3 hari yang lalu.',
        ];

        $response = $this->actingAs($this->patientUser)->post('/patient/appointments', $payload);

        $appointment = Appointment::where('patient_id', $this->patient->id)->first();
        $this->assertNotNull($appointment);
        $this->assertEquals(Appointment::STATUS_CONFIRMED, $appointment->status);
        $this->assertEquals('08:30:00', $appointment->appointment_time);
        $this->assertEquals("DOC_{$this->doctor->id}_{$today}_08:30", $appointment->slot_lock_key);

        $response->assertRedirect("/patient/appointments/{$appointment->id}");

        // Verify linked queue
        $this->assertDatabaseHas('queues', [
            'appointment_id' => $appointment->id,
            'clinic_id' => $this->clinic->id,
            'queue_number' => 'A-001',
            'status' => Queue::STATUS_WAITING,
        ]);
    }

    public function test_booking_fails_when_date_is_in_the_past(): void
    {
        $yesterday = now()->subDay()->toDateString();
        $payload = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $yesterday,
            'appointment_time' => '09:00:00',
            'complaint' => 'Pusing dan mual muntah.',
        ];

        $response = $this->actingAs($this->patientUser)->post('/patient/appointments', $payload);

        $response->assertSessionHasErrors('appointment_date');
        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_booking_fails_when_complaint_is_too_short(): void
    {
        $today = now()->toDateString();
        $payload = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'appointment_date' => $today,
            'appointment_time' => '09:00:00',
            'complaint' => 'Flu', // 3 characters, fails min:5
        ];

        $response = $this->actingAs($this->patientUser)->post('/patient/appointments', $payload);

        $response->assertSessionHasErrors('complaint');
        $this->assertDatabaseCount('appointments', 0);
    }

    public function test_patient_can_cancel_their_own_confirmed_appointment(): void
    {
        $today = now()->toDateString();
        $appointment = Appointment::create([
            'booking_code' => Appointment::generateBookingCode($today),
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $today,
            'appointment_time' => '09:00:00',
            'slot_lock_key' => "DOC_{$this->doctor->id}_{$today}_09:00",
            'queue_number' => 'A-001',
            'queue_index' => 1,
            'complaint' => 'Demam tinggi dan sakit kepala.',
            'status' => Appointment::STATUS_CONFIRMED,
            'created_by' => $this->patientUser->id,
        ]);

        $queue = Queue::create([
            'appointment_id' => $appointment->id,
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'patient_id' => $this->patient->id,
            'queue_date' => $today,
            'queue_number' => 'A-001',
            'sequence' => 1,
            'status' => Queue::STATUS_WAITING,
        ]);

        $response = $this->actingAs($this->patientUser)
            ->post("/patient/appointments/{$appointment->id}/cancel", [
                'cancellation_reason' => 'Ada keperluan mendadak di luar kota.',
            ]);

        $response->assertSessionHasNoErrors();
        $appointment->refresh();
        $queue->refresh();

        $this->assertEquals(Appointment::STATUS_CANCELLED, $appointment->status);
        $this->assertEquals(Queue::STATUS_CANCELLED, $queue->status);
        $this->assertEquals('Ada keperluan mendadak di luar kota.', $appointment->cancellation_reason);
    }
}
