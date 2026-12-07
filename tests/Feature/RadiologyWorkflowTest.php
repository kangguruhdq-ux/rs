<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\Patient;
use App\Models\RadiologyOrder;
use App\Models\RadiologyResult;
use App\Models\User;
use App\Services\RadiologyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RadiologyWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $radiologyUser;
    protected User $doctorUser;
    protected Doctor $doctor;
    protected User $patientUserA;
    protected Patient $patientA;
    protected User $patientUserB;
    protected Patient $patientB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->radiologyUser = User::factory()->create([
            'role' => User::ROLE_RADIOLOGY,
            'email' => 'radiology.test@example.com',
        ]);

        $this->doctorUser = User::factory()->create([
            'role' => User::ROLE_DOCTOR,
            'email' => 'doc.rad@example.com',
        ]);

        $clinic = Clinic::first() ?: Clinic::create([
            'name' => 'Poli Umum',
            'code' => 'UMU',
            'slug' => 'poli-umum',
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $this->doctorUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Radiolog Sp.Rad',
            'specialization' => 'Spesialis Radiologi',
            'license_number' => 'SIP-RAD-001',
            'status' => 'ACTIVE',
        ]);

        $this->patientUserA = User::factory()->create([
            'role' => User::ROLE_PATIENT,
            'email' => 'patient.a@example.com',
        ]);
        $this->patientA = Patient::create([
            'user_id' => $this->patientUserA->id,
            'patient_number' => Patient::generatePatientNumber(),
            'nik' => '3171019999990001',
            'full_name' => 'Pasien A Radiologi',
            'date_of_birth' => '1990-01-01',
            'gender' => 'L',
            'phone' => '081234567891',
            'address' => 'Jl. Merdeka No. 1',
        ]);

        $this->patientUserB = User::factory()->create([
            'role' => User::ROLE_PATIENT,
            'email' => 'patient.b@example.com',
        ]);
        $this->patientB = Patient::create([
            'user_id' => $this->patientUserB->id,
            'patient_number' => Patient::generatePatientNumber(),
            'nik' => '3171019999990002',
            'full_name' => 'Pasien B Radiologi',
            'date_of_birth' => '1992-02-02',
            'gender' => 'P',
            'phone' => '081234567892',
            'address' => 'Jl. Merdeka No. 2',
        ]);
    }

    public function test_radiology_staff_can_view_dashboard_and_orders(): void
    {
        $response = $this->actingAs($this->radiologyUser)->get(route('staff.radiology.index'));
        $response->assertStatus(200);
        $response->assertSee('Layanan Radiologi');
    }

    public function test_full_radiology_lifecycle_and_result_amendment(): void
    {
        Storage::fake('local');

        // 1. Create Order
        $service = app(RadiologyService::class);
        $order = $service->createOrder([
            'patient_id' => $this->patientA->id,
            'exam_type' => 'Rontgen Thorax PA / AP',
            'priority' => 'ROUTINE',
            'clinical_indication' => 'Batuk lama > 2 minggu, evaluasi infiltrat',
        ], $this->doctor, $this->doctorUser);

        $this->assertEquals(RadiologyOrder::STATUS_ORDERED, $order->status);
        $this->assertDatabaseHas('radiology_orders', [
            'id' => $order->id,
            'status' => 'ORDERED',
            'exam_type' => 'Rontgen Thorax PA / AP',
        ]);

        // 2. Schedule
        $scheduledTime = now()->addHours(2)->format('Y-m-d H:i:s');
        $this->actingAs($this->radiologyUser)
            ->post(route('staff.radiology.schedule', $order), [
                'scheduled_at' => $scheduledTime,
            ])
            ->assertRedirect();

        $this->assertEquals(RadiologyOrder::STATUS_SCHEDULED, $order->fresh()->status);

        // 3. Check-In
        $this->actingAs($this->radiologyUser)
            ->post(route('staff.radiology.checkin', $order))
            ->assertRedirect();

        $this->assertEquals(RadiologyOrder::STATUS_CHECKED_IN, $order->fresh()->status);

        // 4. Start Exam
        $this->actingAs($this->radiologyUser)
            ->post(route('staff.radiology.start-exam', $order))
            ->assertRedirect();

        $this->assertEquals(RadiologyOrder::STATUS_IN_PROGRESS, $order->fresh()->status);

        // 5. Submit Result with File
        $fakeFile = UploadedFile::fake()->create('rontgen_thorax.jpg', 500, 'image/jpeg');
        $this->actingAs($this->radiologyUser)
            ->post(route('staff.radiology.submit-result', $order), [
                'radiologist_name' => 'dr. Radiolog Sp.Rad',
                'findings' => 'Cor normal CTR < 50%. Pulmo: corakan bronkovaskular dalam batas normal.',
                'impression' => 'Cor dan pulmo dalam batas normal, tidak tampak infiltrat aktif.',
                'attachment' => $fakeFile,
                'auto_verify' => '1',
            ])
            ->assertRedirect(route('staff.radiology.show', $order));

        $order->refresh();
        $this->assertEquals(RadiologyOrder::STATUS_COMPLETED, $order->status);
        $this->assertNotNull($order->result);
        $this->assertTrue($order->result->is_verified);
        $this->assertNotNull($order->result->file_path);

        // 6. Amend Result
        $this->actingAs($this->radiologyUser)
            ->post(route('staff.radiology.amend', $order), [
                'amendment_reason' => 'Koreksi penulisan diagnosa diferensial',
                'findings' => 'Cor normal CTR < 50%. Pulmo: corakan sedikit meningkat di suprahiler kanan.',
                'impression' => 'Cor normal, pulmo suspek proses spesifik minimal.',
            ])
            ->assertRedirect(route('staff.radiology.show', $order));

        $order->refresh();
        $this->assertTrue($order->result->is_amended);
        $this->assertEquals('Koreksi penulisan diagnosa diferensial', $order->result->amendment_reason);

        // 7. Patient A can view result
        $this->actingAs($this->patientUserA)
            ->get(route('patient.radiology.show', $order))
            ->assertStatus(200)
            ->assertSee('Cor normal');

        // 8. Patient B CANNOT view Patient A result (Patient Isolation)
        $this->actingAs($this->patientUserB)
            ->get(route('patient.radiology.show', $order))
            ->assertStatus(403);
    }
}
