<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\User;
use App\Services\PharmacyService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Tests\TestCase;

class PharmacyStockTest extends TestCase
{
    use RefreshDatabase;

    private User $pharmacist;
    private User $doctorUser;
    private Doctor $doctor;
    private Patient $patient;
    private Medicine $amoxicillin;
    private Medicine $paracetamol;
    private PharmacyService $pharmacyService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->pharmacyService = app(PharmacyService::class);

        // Pharmacist User
        $this->pharmacist = User::create([
            'name' => 'Apoteker Rina, S.Farm',
            'username' => 'apt_rina',
            'email' => 'rina@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PHARMACY,
        ]);

        // Clinic & Doctor
        $clinic = Clinic::create([
            'name' => 'Poli Umum',
            'slug' => 'poli-umum',
            'code' => 'GEN',
            'queue_prefix' => 'A',
            'is_active' => true,
        ]);

        $this->doctorUser = User::create([
            'name' => 'dr. Anton',
            'username' => 'dr_anton',
            'email' => 'anton@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $this->doctorUser->id,
            'clinic_id' => $clinic->id,
            'doctor_number' => Doctor::generateDoctorNumber(),
            'full_name' => 'dr. Anton',
            'license_number' => 'SIP-33333/2026',
            'specialization' => 'Dokter Umum',
            'status' => 'ACTIVE',
        ]);

        // Patient
        $patientUser = User::create([
            'name' => 'Pasien Budi',
            'username' => 'pasien_budi',
            'email' => 'budi@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $this->patient = Patient::create([
            'user_id' => $patientUser->id,
            'patient_number' => 'RM-2026-000501',
            'nik' => '3201015015010001',
            'full_name' => 'Budi Gunawan',
            'date_of_birth' => '1985-04-12',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Kenanga No. 12',
            'phone' => '081300000001',
        ]);

        // Medicines
        $this->amoxicillin = Medicine::create([
            'sku' => 'MED-AMOX-500',
            'name' => 'Amoxicillin 500mg',
            'category' => 'Antibiotik',
            'unit' => 'Kapsul',
            'price' => 2500,
            'stock' => 50,
            'minimum_stock' => 10,
            'batch_number' => 'BATCH-AMOX-2026',
            'is_active' => true,
        ]);

        $this->paracetamol = Medicine::create([
            'sku' => 'MED-PCT-500',
            'name' => 'Paracetamol 500mg',
            'category' => 'Analgesik & Antipiretik',
            'unit' => 'Tablet',
            'price' => 1000,
            'stock' => 5, // Only 5 in stock!
            'minimum_stock' => 10,
            'batch_number' => 'BATCH-PCT-2026',
            'is_active' => true,
        ]);
    }

    public function test_doctor_can_create_prescription(): void
    {
        $prescription = $this->pharmacyService->createPrescription([
            'patient_id' => $this->patient->id,
            'notes' => 'Minum sesudah makan',
            'items' => [
                [
                    'medicine_id' => $this->amoxicillin->id,
                    'dosage' => '500mg',
                    'frequency' => '3x1 hari',
                    'duration' => '5 hari',
                    'quantity' => 15,
                ],
            ],
        ], $this->doctor, $this->doctorUser);

        $this->assertNotNull($prescription);
        $this->assertEquals(Prescription::STATUS_PENDING, $prescription->status);
        $this->assertCount(1, $prescription->items);
        $this->assertEquals(15, $prescription->items->first()->quantity);
        $this->assertEquals(37500, (float) $prescription->items->first()->total_price);
    }

    public function test_pharmacist_can_dispense_prescription_and_stock_is_deducted_in_ledger(): void
    {
        $prescription = $this->pharmacyService->createPrescription([
            'patient_id' => $this->patient->id,
            'notes' => 'Habiskan antibiotik',
            'items' => [
                [
                    'medicine_id' => $this->amoxicillin->id,
                    'dosage' => '500mg',
                    'frequency' => '3x1 hari',
                    'duration' => '5 hari',
                    'quantity' => 15,
                ],
            ],
        ], $this->doctor, $this->doctorUser);

        $initialStock = $this->amoxicillin->stock; // 50

        // Dispense prescription
        $dispensedRx = $this->pharmacyService->dispensePrescription($prescription, $this->pharmacist);

        $this->assertEquals(Prescription::STATUS_DISPENSED, $dispensedRx->status);
        $this->assertEquals($this->pharmacist->id, $dispensedRx->dispensed_by);

        // Stock in medicines table must be deducted to 35
        $this->amoxicillin->refresh();
        $this->assertEquals($initialStock - 15, $this->amoxicillin->stock);

        // Stock movement ledger entry must exist
        $this->assertDatabaseHas('medicine_stock_movements', [
            'medicine_id' => $this->amoxicillin->id,
            'type' => MedicineStockMovement::TYPE_DISPENSE,
            'before_stock' => 50,
            'quantity' => -15,
            'after_stock' => 35,
            'reference_number' => $prescription->prescription_number,
            'created_by' => $this->pharmacist->id,
        ]);
    }

    public function test_dispense_fails_when_stock_is_insufficient(): void
    {
        // Paracetamol has only 5 in stock. Doctor prescribes 10.
        $prescription = $this->pharmacyService->createPrescription([
            'patient_id' => $this->patient->id,
            'notes' => 'Jika demam',
            'items' => [
                [
                    'medicine_id' => $this->paracetamol->id,
                    'dosage' => '500mg',
                    'frequency' => '3x1 hari',
                    'duration' => '3 hari',
                    'quantity' => 10, // Requesting 10 but only 5 available!
                ],
            ],
        ], $this->doctor, $this->doctorUser);

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage("Stok obat {$this->paracetamol->name} tidak mencukupi (Tersedia: 5, Diminta: 10).");

        $this->pharmacyService->dispensePrescription($prescription, $this->pharmacist);

        // Stock remains untouched
        $this->paracetamol->refresh();
        $this->assertEquals(5, $this->paracetamol->stock);

        // Status remains pending
        $prescription->refresh();
        $this->assertEquals(Prescription::STATUS_PENDING, $prescription->status);
    }

    public function test_pharmacist_can_adjust_stock_manually(): void
    {
        $response = $this->actingAs($this->pharmacist)->post("/staff/pharmacy/inventory/{$this->amoxicillin->id}/adjust", [
            'type' => MedicineStockMovement::TYPE_ADJUSTMENT,
            'quantity' => 20, // Add 20 units
            'notes' => 'Hasil stock opname fisik gudang farmasi',
        ]);

        $response->assertSessionHasNoErrors();

        $this->amoxicillin->refresh();
        $this->assertEquals(70, $this->amoxicillin->stock); // 50 + 20

        $this->assertDatabaseHas('medicine_stock_movements', [
            'medicine_id' => $this->amoxicillin->id,
            'type' => MedicineStockMovement::TYPE_ADJUSTMENT,
            'before_stock' => 50,
            'quantity' => 20,
            'after_stock' => 70,
            'created_by' => $this->pharmacist->id,
        ]);
    }
}
