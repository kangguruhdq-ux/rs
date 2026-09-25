<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use App\Services\InpatientService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class BedAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private User $nurse;
    private User $doctorUser;
    private Doctor $doctor;
    private Patient $patient1;
    private Patient $patient2;
    private Bed $bed;
    private InpatientService $inpatientService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->inpatientService = app(InpatientService::class);

        // Nurse
        $this->nurse = User::create([
            'name' => 'Perawat Siti, S.Kep',
            'username' => 'nurse_siti',
            'email' => 'siti@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_NURSE,
        ]);

        // Doctor
        $clinic = Clinic::create([
            'name' => 'Poli Penyakit Dalam',
            'slug' => 'penyakit-dalam',
            'code' => 'INT',
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);

        $this->doctorUser = User::create([
            'name' => 'dr. Budi Santoso, Sp.PD',
            'username' => 'dr_budi',
            'email' => 'dr.budi@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $this->doctorUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Budi Santoso, Sp.PD',
            'license_number' => 'SIP-11111/2026',
            'specialization' => 'Spesialis Penyakit Dalam',
            'status' => 'ACTIVE',
        ]);

        // Patients
        $user1 = User::create([
            'name' => 'Pasien Rawat Inap 1',
            'username' => 'pasien_inap1',
            'email' => 'inap1@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);
        $this->patient1 = Patient::create([
            'user_id' => $user1->id,
            'patient_number' => 'RM-2026-000701',
            'nik' => '3201017017010001',
            'full_name' => 'Pasien Rawat Inap 1',
            'date_of_birth' => '1980-01-01',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Rawat Inap No. 1',
            'phone' => '081270000001',
        ]);

        $user2 = User::create([
            'name' => 'Pasien Rawat Inap 2',
            'username' => 'pasien_inap2',
            'email' => 'inap2@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);
        $this->patient2 = Patient::create([
            'user_id' => $user2->id,
            'patient_number' => 'RM-2026-000702',
            'nik' => '3201017027020002',
            'full_name' => 'Pasien Rawat Inap 2',
            'date_of_birth' => '1985-05-05',
            'gender' => 'P',
            'blood_type' => 'A',
            'address' => 'Jl. Rawat Inap No. 2',
            'phone' => '081270000002',
        ]);

        // Ward, Room & Bed
        $ward = Ward::create([
            'name' => 'Bangsal Melati',
            'gender_policy' => 'ALL',
            'description' => 'Bangsal Rawat Inap Umum Kelas 1',
        ]);

        $room = Room::create([
            'ward_id' => $ward->id,
            'room_number' => '301',
            'room_class' => 'KELAS_1',
            'price_per_day' => 450000,
        ]);

        $this->bed = Bed::create([
            'room_id' => $room->id,
            'bed_number' => '301-A',
            'status' => Bed::STATUS_AVAILABLE,
        ]);
    }

    public function test_nurse_can_admit_patient_to_available_bed(): void
    {
        $admission = $this->inpatientService->admitPatient([
            'patient_id' => $this->patient1->id,
            'bed_id' => $this->bed->id,
            'diagnosis_initial' => 'Demam Berdarah Dengue (DBD) Derajat II',
            'admission_date' => now()->toDateString(),
        ], $this->doctor, $this->nurse);

        $this->assertNotNull($admission);
        $this->assertEquals(Admission::STATUS_ACTIVE, $admission->status);
        $this->assertEquals("BED_{$this->bed->id}", $admission->active_bed_lock);

        // Bed status must be updated to OCCUPIED
        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed->status);
    }

    public function test_cannot_admit_another_patient_to_occupied_bed(): void
    {
        // 1. Admit patient 1
        $this->inpatientService->admitPatient([
            'patient_id' => $this->patient1->id,
            'bed_id' => $this->bed->id,
            'diagnosis_initial' => 'Demam Berdarah Dengue',
            'admission_date' => now()->toDateString(),
        ], $this->doctor, $this->nurse);

        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed->status);

        // 2. Attempt to admit patient 2 to the SAME bed
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Tempat tidur {$this->bed->bed_number} sedang tidak tersedia (Status: OCCUPIED).");

        $this->inpatientService->admitPatient([
            'patient_id' => $this->patient2->id,
            'bed_id' => $this->bed->id,
            'diagnosis_initial' => 'Gastroenteritis Akut',
            'admission_date' => now()->toDateString(),
        ], $this->doctor, $this->nurse);
    }

    public function test_nurse_can_discharge_patient_and_release_bed_lock(): void
    {
        // 1. Admit patient 1 for 3 days
        $admissionDate = now()->subDays(3)->toDateString();
        $admission = $this->inpatientService->admitPatient([
            'patient_id' => $this->patient1->id,
            'bed_id' => $this->bed->id,
            'diagnosis_initial' => 'Tifoid Fever',
            'admission_date' => $admissionDate,
        ], $this->doctor, $this->nurse);

        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed->status);

        // 2. Discharge patient 1
        $dischargeDate = now()->toDateString();
        $discharged = $this->inpatientService->dischargePatient($admission, [
            'discharge_date' => $dischargeDate,
            'diagnosis_discharge' => 'Sembuh total, trombosit stabil.',
        ], $this->nurse);

        $this->assertEquals(Admission::STATUS_DISCHARGED, $discharged->status);
        $this->assertNull($discharged->active_bed_lock); // Lock released!

        // Bed must now be AVAILABLE again
        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_AVAILABLE, $this->bed->status);

        // Invoice for 3 days of room stay created (3 x 450,000 = 1,350,000)
        $invoice = Invoice::where('admission_id', $admission->id)->first();
        $this->assertNotNull($invoice);
        $this->assertEquals(1350000, (float) $invoice->total_amount);

        // 3. Verify Patient 2 can now be admitted to the freed bed
        $admission2 = $this->inpatientService->admitPatient([
            'patient_id' => $this->patient2->id,
            'bed_id' => $this->bed->id,
            'diagnosis_initial' => 'Pneumonia Komunitas',
            'admission_date' => now()->toDateString(),
        ], $this->doctor, $this->nurse);

        $this->assertNotNull($admission2);
        $this->assertEquals(Admission::STATUS_ACTIVE, $admission2->status);
        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed->status);
    }
}
