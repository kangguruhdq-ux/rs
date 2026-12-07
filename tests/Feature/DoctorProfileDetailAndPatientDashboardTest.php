<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorProfileDetailAndPatientDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $patientUser;
    protected Patient $patient;
    protected User $adminUser;
    protected Clinic $clinic;
    protected Doctor $doctor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->patientUser = User::factory()->create([
            'role' => User::ROLE_PATIENT,
            'email' => 'patient.test@example.com',
        ]);

        $this->patient = Patient::create([
            'user_id' => $this->patientUser->id,
            'patient_number' => Patient::generatePatientNumber(),
            'nik' => '3171011111110001',
            'full_name' => 'Pasien Testing Dashboard',
            'date_of_birth' => '1990-05-15',
            'gender' => 'L',
            'blood_type' => 'O',
            'phone' => '081233334444',
            'address' => 'Jl. Pengujian No. 1',
        ]);

        $this->adminUser = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'email' => 'admin.test@example.com',
        ]);

        $this->clinic = Clinic::create([
            'name' => 'Klinik Bedah Umum',
            'slug' => 'klinik-bedah-umum',
            'code' => 'BDH',
            'queue_prefix' => 'C',
            'description' => 'Pelayanan bedah komprehensif',
            'location' => 'Gedung B Lantai 2',
            'consultation_duration' => 20,
            'is_active' => true,
        ]);

        $doctorUser = User::factory()->create([
            'role' => User::ROLE_DOCTOR,
            'email' => 'dr.pudji.test@example.com',
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $doctorUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'Pudji Sri Rasmiati, dr., Sp.B, FINACS, MPH',
            'specialization' => 'Spesialis Bedah Umum',
            'license_number' => 'SIP-318/SPB/DKI/2021',
            'education' => 'SpB., MPH',
            'motto' => 'Mengutamakan ketelitian tindakan dan pemulihan optimal.',
            'schedule_note' => 'Jadwal sewaktu - waktu berubah. Info lebih lanjut silahkan hubungi bagian Pendaftaran.',
            'biography' => 'Dokter spesialis bedah umum berpengalaman.',
            'status' => 'ACTIVE',
        ]);

        // Add schedules: Senin, Selasa, Kamis
        DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => 1, // Senin
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'quota' => 20,
            'status' => 'ACTIVE',
        ]);
        DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => 2, // Selasa
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'quota' => 20,
            'status' => 'ACTIVE',
        ]);
        DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => 4, // Kamis
            'start_time' => '11:00:00',
            'end_time' => '13:00:00',
            'quota' => 20,
            'status' => 'ACTIVE',
        ]);
    }

    public function test_patient_dashboard_renders_without_route_error(): void
    {
        $response = $this->actingAs($this->patientUser)->get(route('patient.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Profil Saya');
        $response->assertSee($this->patient->full_name);
    }

    public function test_public_doctor_profile_detail_renders_all_fields_and_schedule_table(): void
    {
        // 1. Visit doctor listing
        $listingResponse = $this->get(route('doctors.index'));
        $listingResponse->assertStatus(200);
        $listingResponse->assertSee('Pudji Sri Rasmiati, dr., Sp.B, FINACS, MPH');
        $listingResponse->assertSee('Detail');
        $listingResponse->assertSee('Daftar Antrean');

        // 2. Visit doctor detail profile page
        $detailResponse = $this->get(route('doctors.show', $this->doctor));
        $detailResponse->assertStatus(200);

        // Check required fields from user request
        $detailResponse->assertSee('Pudji Sri Rasmiati, dr., Sp.B, FINACS, MPH');
        $detailResponse->assertSee('Klinik Bedah Umum');
        $detailResponse->assertSee('SpB., MPH');
        $detailResponse->assertSee('Mengutamakan ketelitian tindakan');
        $detailResponse->assertSee('Jadwal sewaktu - waktu berubah. Info lebih lanjut silahkan hubungi bagian Pendaftaran.');

        // Check schedule columns
        $detailResponse->assertSee('Senin');
        $detailResponse->assertSee('Selasa');
        $detailResponse->assertSee('Rabu');
        $detailResponse->assertSee('Kamis');
        $detailResponse->assertSee('Jumat');
        $detailResponse->assertSee('Sabtu');
        $detailResponse->assertSee('Minggu');
        $detailResponse->assertSee('11:00 - 13:00');

        // Check booking button
        $detailResponse->assertSee('Daftar Antrean');
    }

    public function test_admin_can_update_doctor_motto_and_schedule_note(): void
    {
        $response = $this->actingAs($this->adminUser)->put(route('admin.doctors.update', $this->doctor), [
            'name' => $this->doctor->full_name,
            'email' => 'dr.pudji.updated@example.com',
            'phone' => '081299998888',
            'clinic_id' => $this->clinic->id,
            'specialization' => 'Spesialis Bedah Umum Lanjutan',
            'license_number' => $this->doctor->license_number,
            'education' => 'SpB(K) Onk., MPH',
            'motto' => 'Motto dokter terbaru dari admin.',
            'schedule_note' => 'Keterangan jadwal khusus libur nasional.',
            'status' => 'ACTIVE',
        ]);

        $response->assertRedirect(route('admin.doctors.index'));

        $this->doctor->refresh();
        $this->assertEquals('Motto dokter terbaru dari admin.', $this->doctor->motto);
        $this->assertEquals('Keterangan jadwal khusus libur nasional.', $this->doctor->schedule_note);
        $this->assertEquals('SpB(K) Onk., MPH', $this->doctor->education);
    }
}
