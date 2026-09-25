<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientIsolationTest extends TestCase
{
    use RefreshDatabase;

    private User $patientAUser;
    private Patient $patientA;

    private User $patientBUser;
    private Patient $patientB;

    private Doctor $doctor;
    private Clinic $clinic;

    protected function setUp(): void
    {
        parent::setUp();

        // Clinic
        $this->clinic = Clinic::create([
            'name' => 'Poli Penyakit Dalam',
            'slug' => 'penyakit-dalam',
            'code' => 'INT',
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);

        // Doctor
        $docUser = User::create([
            'name' => 'dr. Budi Santoso, Sp.PD',
            'username' => 'dr_budi',
            'email' => 'dr.budi@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $docUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Budi Santoso, Sp.PD',
            'license_number' => 'SIP-12345/2026',
            'specialization' => 'Spesialis Penyakit Dalam',
            'status' => 'ACTIVE',
        ]);

        // Patient A
        $this->patientAUser = User::create([
            'name' => 'Pasien A',
            'username' => 'pasien_a',
            'email' => 'pasien_a@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patientA = Patient::create([
            'user_id' => $this->patientAUser->id,
            'patient_number' => 'RM-2026-000001',
            'nik' => '3201010000000001',
            'full_name' => 'Pasien A',
            'date_of_birth' => '1990-01-01',
            'gender' => 'L',
            'blood_type' => 'A',
            'address' => 'Jl. Merdeka No. 1',
            'phone' => '081111111111',
        ]);

        // Patient B
        $this->patientBUser = User::create([
            'name' => 'Pasien B',
            'username' => 'pasien_b',
            'email' => 'pasien_b@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patientB = Patient::create([
            'user_id' => $this->patientBUser->id,
            'patient_number' => 'RM-2026-000002',
            'nik' => '3201010000000002',
            'full_name' => 'Pasien B',
            'date_of_birth' => '1992-02-02',
            'gender' => 'P',
            'blood_type' => 'B',
            'address' => 'Jl. Kebangsaan No. 2',
            'phone' => '082222222222',
        ]);
    }

    public function test_patient_a_cannot_view_patient_b_medical_record(): void
    {
        $recordB = MedicalRecord::create([
            'record_number' => 'MR-20260925-0001',
            'patient_id' => $this->patientB->id,
            'doctor_id' => $this->doctor->id,
            'visit_date' => now()->toDateString(),
            'chief_complaint' => 'Pasien mengeluh sesak napas berat',
            'vital_signs' => ['bp' => '140/90', 'spo2' => '94%'],
            'physical_examination' => 'Wheezing bilateral',
            'diagnosis' => 'Asma Bronkiale eksaserbasi akut',
            'treatment' => 'Nebulisasi Ventolin + Pulmicort',
            'is_amended' => false,
        ]);

        // Patient A attempts to view Patient B's medical record
        $response = $this->actingAs($this->patientAUser)
            ->get("/patient/medical-records/{$recordB->id}");

        $response->assertStatus(403);
    }

    public function test_patient_a_cannot_view_patient_b_invoice(): void
    {
        $invoiceB = Invoice::create([
            'invoice_number' => 'INV-20260925-0001',
            'patient_id' => $this->patientB->id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(1)->toDateString(),
            'subtotal' => 250000,
            'discount' => 0,
            'tax' => 0,
            'total_amount' => 250000,
            'paid_amount' => 0,
            'status' => Invoice::STATUS_ISSUED,
            'notes' => 'Tagihan Rawat Jalan Pasien B',
        ]);

        // Patient A attempts to view Patient B's invoice
        $response = $this->actingAs($this->patientAUser)
            ->get("/patient/invoices/{$invoiceB->id}");

        $response->assertStatus(403);
    }

    public function test_patient_a_cannot_view_patient_b_laboratory_results(): void
    {
        $labB = LabOrder::create([
            'order_number' => 'LAB-20260925-0001',
            'patient_id' => $this->patientB->id,
            'doctor_id' => $this->doctor->id,
            'status' => LabOrder::STATUS_VERIFIED,
            'clinical_notes' => 'Pemeriksaan Darah Lengkap',
        ]);

        // Patient A attempts to view Patient B's lab order
        $response = $this->actingAs($this->patientAUser)
            ->get("/patient/laboratory/{$labB->id}");

        $response->assertStatus(403);
    }

    public function test_patient_cannot_access_staff_or_admin_dashboards(): void
    {
        $restrictedRoutes = [
            '/doctor/dashboard',
            '/staff/nurse',
            '/staff/registration',
            '/staff/pharmacy',
            '/staff/laboratory',
            '/admin',
            '/superadmin/health',
            '/superadmin/settings',
        ];

        foreach ($restrictedRoutes as $route) {
            $response = $this->actingAs($this->patientAUser)->get($route);
            $response->assertStatus(403);
        }
    }
}
