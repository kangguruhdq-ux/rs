<?php

namespace Tests\Feature;

use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Queue;
use App\Models\MedicineStockMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EndToEndHospitalFlowTest extends TestCase
{
    use RefreshDatabase;

    protected User $doctorUser;
    protected Doctor $doctor;
    protected Clinic $clinic;
    protected DoctorSchedule $schedule;
    protected User $staffUser;
    protected User $pharmacistUser;
    protected Medicine $medicine;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Clinic
        $this->clinic = Clinic::create([
            'name' => 'Poliklinik Penyakit Dalam',
            'code' => 'INT',
            'slug' => 'poliklinik-penyakit-dalam',
            'queue_prefix' => 'B',
            'consultation_duration' => 15,
            'is_active' => true,
        ]);

        // 2. Setup Doctor User & Profile
        $this->doctorUser = User::create([
            'name' => 'dr. Hendra Wijaya, Sp.PD',
            'username' => 'dr_hendra',
            'email' => 'dr.hendra@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_DOCTOR,
            'phone' => '081122334455',
            'is_suspended' => false,
        ]);

        $this->doctor = Doctor::create([
            'user_id' => $this->doctorUser->id,
            'clinic_id' => $this->clinic->id,
            'doctor_number' => 'DOC-INT-001',
            'full_name' => 'dr. Hendra Wijaya, Sp.PD',
            'specialization' => 'Spesialis Penyakit Dalam',
            'license_number' => 'SIP-PD-2026-001',
            'status' => 'ACTIVE',
        ]);

        // 3. Setup Doctor Schedule for today
        $todayDayOfWeek = Carbon::now('Asia/Jakarta')->dayOfWeek;
        $this->schedule = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => $todayDayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '14:00:00',
            'consultation_duration' => 15,
            'quota' => 30,
            'status' => 'ACTIVE',
        ]);

        // 4. Setup Registration Staff User
        $this->staffUser = User::create([
            'name' => 'Staf Loket Pendaftaran',
            'username' => 'staff_loket',
            'email' => 'loket@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_REGISTRATION,
            'phone' => '081299887766',
            'is_suspended' => false,
        ]);

        // 5. Setup Pharmacist User
        $this->pharmacistUser = User::create([
            'name' => 'Apt. Sarah Kusuma, S.Farm',
            'username' => 'apt_sarah',
            'email' => 'sarah.apt@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PHARMACY,
            'phone' => '081377665544',
            'is_suspended' => false,
        ]);

        // 6. Setup Medicine in Inventory
        $this->medicine = Medicine::create([
            'sku' => 'OBT-PCT-500',
            'name' => 'Paracetamol 500mg Tablet',
            'category' => 'Analgesik & Antipiretik',
            'unit' => 'Tablet',
            'price' => 3500,
            'stock' => 100,
            'minimum_stock' => 20,
            'batch_number' => 'BCH-2026-001',
            'expiry_date' => Carbon::now()->addYear()->format('Y-m-d'),
            'is_active' => true,
        ]);
    }

    public function test_complete_frontend_hospital_patient_journey(): void
    {
        $targetDate = Carbon::now('Asia/Jakarta')->format('Y-m-d');

        // =====================================================================
        // TAHAP 1: Registrasi Pasien Baru secara Mandiri di Portal Publik
        // =====================================================================
        $registerPayload = [
            'name' => 'Siti Rahmawati',
            'nik' => '3271015504950005',
            'date_of_birth' => '1995-04-15',
            'gender' => 'P',
            'blood_type' => 'O',
            'address' => 'Jl. Anggrek Melati No. 12, Jakarta',
            'phone' => '081298765432',
            'whatsapp' => '081298765432',
            'email' => 'siti.rahmawati@testpatient.com',
            'username' => 'siti_rahma',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
            'emergency_contact_name' => 'Ahmad Fauzi',
            'emergency_contact_phone' => '081299001122',
            'emergency_contact_relation' => 'Suami',
            'allergy_notes' => 'Tidak ada alergi obat',
        ];

        $regResponse = $this->post(route('register'), $registerPayload);
        $regResponse->assertRedirect(route('patient.dashboard'));

        $newPatientUser = User::where('email', 'siti.rahmawati@testpatient.com')->first();
        $this->assertNotNull($newPatientUser);
        $this->assertEquals('Siti Rahmawati', $newPatientUser->name);
        $this->assertNotNull($newPatientUser->patient);
        $this->assertStringStartsWith('RM-', $newPatientUser->patient->patient_number);

        $patientModel = $newPatientUser->patient;

        // =====================================================================
        // TAHAP 2: Pasien Booking Janji Temu (Antrean Poliklinik)
        // =====================================================================
        $bookingPayload = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $targetDate,
            'appointment_time' => '08:30',
            'complaint' => 'Demam tinggi disertai sakit kepala sejak kemarin malam',
        ];

        $bookResponse = $this->actingAs($newPatientUser)
            ->post(route('patient.appointments.store'), $bookingPayload);

        $bookResponse->assertRedirect();

        $appointment = Appointment::where('patient_id', $patientModel->id)->first();
        $this->assertNotNull($appointment);
        $bookResponse->assertRedirect(route('patient.appointments.show', $appointment));
        $this->assertEquals($this->clinic->id, $appointment->clinic_id);
        $this->assertEquals($this->doctor->id, $appointment->doctor_id);
        $this->assertNotNull($appointment->queue_number);
        $this->assertEquals('B-001', $appointment->queue_number);

        // =====================================================================
        // TAHAP 3: Verifikasi Layar TV Antrean Publik (Display TV)
        // =====================================================================
        $displayPage = $this->get(route('display.queues'));
        $displayPage->assertStatus(200);

        $displayResponse = $this->get(route('api.queues.active'));
        $displayResponse->assertStatus(200);
        $displayData = $displayResponse->json();
        $this->assertEquals('success', $displayData['status']);
        $this->assertNotEmpty($displayData['clinics']);

        // =====================================================================
        // TAHAP 4: Petugas Loket Melakukan Check-In Pasien di Hari H
        // =====================================================================
        $checkinResponse = $this->actingAs($this->staffUser)
            ->post(route('staff.registration.checkin', $appointment));
        
        $checkinResponse->assertRedirect();
        $appointment->refresh();
        $this->assertEquals(Appointment::STATUS_CHECKED_IN, $appointment->status);

        // =====================================================================
        // TAHAP 5: Dokter Memeriksa, Input Diagnosis ICD-10, & Terbitkan E-Resep
        // =====================================================================
        $consultPayload = [
            'chief_complaint' => 'Demam tinggi 38.5 C, pusing, menggigil sejak 1 hari lalu',
            'vital_signs' => [
                'blood_pressure' => '120/80',
                'heart_rate' => 86,
                'temperature' => 38.5,
                'respiratory_rate' => 18,
                'weight' => 55,
            ],
            'physical_examination' => 'Faring hiperemis ringan, bunyi jantung normal, paru bersih',
            'diagnosis' => 'Demam Akut (Febris Susp. Viral Infection) - R50.9',
            'treatment' => 'Bed rest, hidrasi cairan 2 liter/hari, antipiretik oral',
            'notes' => 'Kontrol ulang ke poli jika demam berlanjut lebih dari 3 hari',
            'prescriptions' => [
                [
                    'medicine_id' => $this->medicine->id,
                    'dosage' => '500 mg',
                    'frequency' => '3x1 tablet',
                    'duration' => '3 hari',
                    'instruction' => 'Diminum sesudah makan bila demam',
                    'quantity' => 10,
                ],
            ],
        ];

        $consultResponse = $this->actingAs($this->doctorUser)
            ->post(route('doctor.appointments.consult.store', $appointment), $consultPayload);

        $consultResponse->assertRedirect(route('doctor.dashboard'));

        // Cek Rekam Medis (RME)
        $medicalRecord = MedicalRecord::where('appointment_id', $appointment->id)->first();
        $this->assertNotNull($medicalRecord);
        $this->assertStringContainsString('Demam Akut', $medicalRecord->diagnosis);

        // Cek E-Resep
        $prescription = Prescription::where('medical_record_id', $medicalRecord->id)->first();
        $this->assertNotNull($prescription);
        $this->assertEquals(Prescription::STATUS_PENDING, $prescription->status);
        $this->assertCount(1, $prescription->items);

        // =====================================================================
        // TAHAP 6: Apoteker Farmasi Menyerahkan Obat & Potong Stok di Buku Besar
        // =====================================================================
        $initialStock = $this->medicine->stock; // 100

        $dispenseResponse = $this->actingAs($this->pharmacistUser)
            ->post(route('staff.pharmacy.dispense', $prescription));

        $dispenseResponse->assertRedirect();
        $prescription->refresh();
        $this->assertEquals(Prescription::STATUS_DISPENSED, $prescription->status);

        // Cek stok berkurang
        $this->medicine->refresh();
        $this->assertEquals($initialStock - 10, $this->medicine->stock); // 90

        // Cek mutasi buku besar tercatat
        $ledgerMovement = MedicineStockMovement::where('medicine_id', $this->medicine->id)
            ->where('type', MedicineStockMovement::TYPE_DISPENSE)
            ->first();
        $this->assertNotNull($ledgerMovement);
        $this->assertEquals(-10, $ledgerMovement->quantity);

        // =====================================================================
        // TAHAP 7: Kasir / Pembayaran Billing Simulator (Invoice Lunas)
        // =====================================================================
        $invoice = Invoice::where('patient_id', $patientModel->id)->first();
        $this->assertNotNull($invoice);
        $this->assertEquals(Invoice::STATUS_ISSUED, $invoice->status);

        $payPayload = [
            'order_id' => 'SIM-' . time(),
            'payment_method' => 'QRIS',
        ];

        $payResponse = $this->actingAs($newPatientUser)
            ->post(route('patient.invoices.pay.simulator.process', $invoice), $payPayload);

        $payResponse->assertRedirect(route('patient.invoices.show', $invoice));

        $invoice->refresh();
        $this->assertEquals(Invoice::STATUS_PAID, $invoice->status);
        $this->assertTrue($invoice->isFullyPaid());

        // =====================================================================
        // TAHAP 8: Pasien Mengakses Hasil & Dokumen Resmi
        // =====================================================================
        $recordsResponse = $this->actingAs($newPatientUser)
            ->get(route('patient.medical-records.index'));
        $recordsResponse->assertStatus(200);
        $recordsResponse->assertSee('Demam Akut');

        $invoicesResponse = $this->actingAs($newPatientUser)
            ->get(route('patient.invoices.index'));
        $invoicesResponse->assertStatus(200);
        $invoicesResponse->assertSee($invoice->invoice_number);
    }
}
