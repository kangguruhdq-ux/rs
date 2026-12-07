<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PatientBookingOpnamePharmacyAndFollowUpTest extends TestCase
{
    use RefreshDatabase;

    protected User $patientUser;
    protected Patient $patient;
    protected User $doctorUser;
    protected Doctor $doctor;
    protected Clinic $clinic;
    protected DoctorSchedule $schedule;
    protected User $staffUser;
    protected User $nurseUser;
    protected User $pharmacistUser;
    protected Ward $ward;
    protected Room $room;
    protected Bed $bed;
    protected Medicine $medicine;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Setup Patient
        $this->patientUser = User::create([
            'name' => 'Budi Santoso',
            'username' => 'budi_santoso',
            'email' => 'budi.santoso@pasien.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
            'phone' => '081234567890',
            'is_suspended' => false,
        ]);

        $this->patient = Patient::create([
            'user_id' => $this->patientUser->id,
            'patient_number' => 'RM-20260925-001',
            'nik' => '3171012304850001',
            'full_name' => 'Budi Santoso',
            'gender' => 'L',
            'date_of_birth' => '1985-04-23',
            'phone' => '081234567890',
            'address' => 'Jl. Salemba Raya No. 45, Jakarta Pusat',
        ]);

        // 2. Setup Clinic & Doctor
        $this->clinic = Clinic::create([
            'name' => 'Poliklinik Penyakit Dalam',
            'code' => 'INT',
            'slug' => 'poliklinik-penyakit-dalam',
            'queue_prefix' => 'B',
            'consultation_duration' => 15,
            'is_active' => true,
        ]);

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

        // 3. Setup Schedule for today's day of week
        $todayDayOfWeek = Carbon::now('Asia/Jakarta')->dayOfWeek;
        $this->schedule = DoctorSchedule::create([
            'doctor_id' => $this->doctor->id,
            'clinic_id' => $this->clinic->id,
            'day_of_week' => $todayDayOfWeek,
            'start_time' => '08:00:00',
            'end_time' => '15:00:00',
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

        // 5. Setup Nurse User
        $this->nurseUser = User::create([
            'name' => 'Ns. Ratna Dewi, S.Kep',
            'username' => 'nurse_ratna',
            'email' => 'ratna.nurse@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_NURSE,
            'phone' => '081233445566',
            'is_suspended' => false,
        ]);

        // 6. Setup Inpatient Ward, Room, and Bed
        $this->ward = Ward::create([
            'name' => 'Bangsal Rawat Inap Melati',
            'gender_policy' => 'ALL',
            'description' => 'Bangsal perawatan rawat inap penyakit dalam dan bedah dewasa.',
        ]);

        $this->room = Room::create([
            'ward_id' => $this->ward->id,
            'room_number' => 'MELATI-101',
            'room_class' => 'KELAS_1',
            'price_per_day' => 450000,
        ]);

        $this->bed = Bed::create([
            'room_id' => $this->room->id,
            'bed_number' => 'BED-101-A',
            'status' => Bed::STATUS_AVAILABLE,
        ]);

        // 7. Setup Pharmacist User
        $this->pharmacistUser = User::create([
            'name' => 'Apt. Sarah Kusuma, S.Farm',
            'username' => 'apt_sarah',
            'email' => 'sarah.apt@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PHARMACY,
            'phone' => '081377665544',
            'is_suspended' => false,
        ]);

        // 8. Setup Medicine
        $this->medicine = Medicine::create([
            'sku' => 'OBT-IV-RL500',
            'name' => 'Ringer Lactate 500ml Infus',
            'category' => 'Cairan Infus & Elektrolit',
            'unit' => 'Kolf',
            'price' => 25000,
            'stock' => 100,
            'minimum_stock' => 15,
            'batch_number' => 'RL-2026-004',
            'expiry_date' => Carbon::now()->addYears(2)->format('Y-m-d'),
            'is_active' => true,
        ]);
    }

    public function test_complete_patient_journey_booking_opname_pharmacy_and_follow_up(): void
    {
        $todayDate = Carbon::now('Asia/Jakarta')->format('Y-m-d');
        $nextWeekDate = Carbon::now('Asia/Jakarta')->addDays(7)->format('Y-m-d');

        // =====================================================================
        // TAHAP 1: Pasien Melakukan Booking Janji Temu Awal (Hari Ini)
        // =====================================================================
        $bookingPayload = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $todayDate,
            'appointment_time' => '08:30',
            'complaint' => 'Demam tinggi 4 hari, lemas berat, mual muntah, nyeri sendi hebat.',
        ];

        $bookResponse = $this->actingAs($this->patientUser)
            ->post(route('patient.appointments.store'), $bookingPayload);

        $appointment1 = Appointment::where('patient_id', $this->patient->id)
            ->whereDate('appointment_date', $todayDate)
            ->first();

        $this->assertNotNull($appointment1);
        $bookResponse->assertRedirect(route('patient.appointments.show', $appointment1));
        $this->assertEquals('B-001', $appointment1->queue_number);
        $this->assertEquals(Appointment::STATUS_CONFIRMED, $appointment1->status);

        // Petugas Loket Melakukan Check-in Pasien
        $checkinResponse = $this->actingAs($this->staffUser)
            ->post(route('staff.registration.checkin', $appointment1));
        $checkinResponse->assertRedirect();

        $appointment1->refresh();
        $this->assertEquals(Appointment::STATUS_CHECKED_IN, $appointment1->status);

        // =====================================================================
        // TAHAP 2: Dokter Memeriksa, Mendiagnosis & Menginstruksikan Rawat Inap + Kontrol
        // =====================================================================
        $consultPayload = [
            'chief_complaint' => 'Demam tinggi mendadak hari ke-4, trombosit 52.000 /uL, hematokrit meningkat.',
            'vital_signs' => [
                'blood_pressure' => '100/70',
                'heart_rate' => 98,
                'temperature' => 39.4,
                'respiratory_rate' => 20,
                'weight' => 65,
            ],
            'physical_examination' => 'Uji tourniquet (+), petekie di lengan bawah, akral hangat.',
            'diagnosis' => 'Dengue Hemorrhagic Fever (DHF) Grade II - A91',
            'treatment' => 'Rawat inap segera (opname), rehidrasi cairan intravena RL 20 tpm, observasi tanda bahaya.',
            'notes' => 'Pasien diopname di bangsal melati. Rencana rawat inap 3-4 hari, kontrol ulang pasca rawat 1 minggu ke depan.',
            'follow_up_date' => $nextWeekDate, // Jadwal kontrol selanjutnya minggu depan!
            'prescriptions' => [
                [
                    'medicine_id' => $this->medicine->id,
                    'dosage' => '500 ml',
                    'frequency' => '20 tetes/menit',
                    'duration' => '3 hari',
                    'instruction' => 'Infus intravena kontinyu',
                    'quantity' => 6,
                ],
            ],
        ];

        $consultResponse = $this->actingAs($this->doctorUser)
            ->post(route('doctor.appointments.consult.store', $appointment1), $consultPayload);

        $consultResponse->assertRedirect(route('doctor.dashboard'));

        // Cek Rekam Medis tersimpan dengan tanggal kontrol minggu depan
        $medicalRecord = MedicalRecord::where('appointment_id', $appointment1->id)->first();
        $this->assertNotNull($medicalRecord);
        $this->assertEquals('Dengue Hemorrhagic Fever (DHF) Grade II - A91', $medicalRecord->diagnosis);
        $this->assertEquals($nextWeekDate, $medicalRecord->follow_up_date->format('Y-m-d'));

        // Cek E-Resep terbit berstatus PENDING
        $prescription = Prescription::where('medical_record_id', $medicalRecord->id)->first();
        $this->assertNotNull($prescription);
        $this->assertEquals(Prescription::STATUS_PENDING, $prescription->status);

        // =====================================================================
        // TAHAP 3: Pasien Opname (Rawat Inap) oleh Perawat & Selesai Rawat (Discharge)
        // =====================================================================
        $this->assertEquals(Bed::STATUS_AVAILABLE, $this->bed->status);

        // Perawat Bangsal melakukan Admisi Rawat Inap (Opname)
        $admitPayload = [
            'patient_id' => $this->patient->id,
            'doctor_id' => $this->doctor->id,
            'bed_id' => $this->bed->id,
            'diagnosis_initial' => 'Demam Berdarah Dengue (DHF) Grade II - Trombositopenia Berat',
            'admission_date' => Carbon::now()->format('Y-m-d H:i:s'),
        ];

        $admitResponse = $this->actingAs($this->nurseUser)
            ->post(route('staff.nurse.admit'), $admitPayload);

        $admitResponse->assertRedirect();
        $admitResponse->assertSessionHas('success');

        // Verifikasi Status Tempat Tidur menjadi OCCUPIED
        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_OCCUPIED, $this->bed->status);

        $admission = Admission::where('patient_id', $this->patient->id)
            ->where('status', Admission::STATUS_ACTIVE)
            ->first();
        $this->assertNotNull($admission);
        $this->assertEquals("BED_{$this->bed->id}", $admission->active_bed_lock);

        // Setelah perawatan selesai dan pasien sembuh, Perawat melakukan Discharge (Pulang)
        $dischargePayload = [
            'discharge_date' => Carbon::now()->addDays(3)->format('Y-m-d H:i:s'),
            'diagnosis_discharge' => 'DHF Grade II dalam fase pemulihan, trombosit naik 165.000 /uL, hemodinamik stabil.',
        ];

        $dischargeResponse = $this->actingAs($this->nurseUser)
            ->post(route('staff.nurse.discharge', $admission), $dischargePayload);

        $dischargeResponse->assertRedirect();
        $dischargeResponse->assertSessionHas('success');

        // Verifikasi Status Tempat Tidur kembali AVAILABLE & Admission DISCHARGED
        $this->bed->refresh();
        $this->assertEquals(Bed::STATUS_AVAILABLE, $this->bed->status);

        $admission->refresh();
        $this->assertEquals(Admission::STATUS_DISCHARGED, $admission->status);
        $this->assertNull($admission->active_bed_lock);

        // =====================================================================
        // TAHAP 4: Apoteker Farmasi Menyerahkan Obat & Pemotongan Stok
        // =====================================================================
        $stockBefore = $this->medicine->stock; // 100

        $dispenseResponse = $this->actingAs($this->pharmacistUser)
            ->post(route('staff.pharmacy.dispense', $prescription));

        $dispenseResponse->assertRedirect(route('staff.pharmacy.index'));
        $dispenseResponse->assertSessionHas('success');

        $prescription->refresh();
        $this->assertEquals(Prescription::STATUS_DISPENSED, $prescription->status);
        $this->assertNotNull($prescription->dispensed_at);

        // Verifikasi stok fisik obat terpotong 6 kolf (100 -> 94)
        $this->medicine->refresh();
        $this->assertEquals($stockBefore - 6, $this->medicine->stock);

        // Verifikasi mutasi buku besar tercatat
        $ledger = MedicineStockMovement::where('medicine_id', $this->medicine->id)
            ->where('type', MedicineStockMovement::TYPE_DISPENSE)
            ->first();
        $this->assertNotNull($ledger);
        $this->assertEquals(-6, $ledger->quantity);

        // =====================================================================
        // TAHAP 5: Pasien Booking Jadwal Kontrol Selanjutnya Minggu Depan
        // =====================================================================
        // Pasien melihat instruksi kontrol minggu depan di rekam medisnya
        $medicalRecordsRes = $this->actingAs($this->patientUser)
            ->get(route('patient.medical-records.index'));
        $medicalRecordsRes->assertStatus(200);
        $medicalRecordsRes->assertSee('Dengue Hemorrhagic Fever');

        // Pasien mendaftarkan janji temu kontrol ulang untuk minggu depan (+7 hari)
        $followUpBookingPayload = [
            'clinic_id' => $this->clinic->id,
            'doctor_id' => $this->doctor->id,
            'doctor_schedule_id' => $this->schedule->id,
            'appointment_date' => $nextWeekDate,
            'appointment_time' => '09:00',
            'complaint' => 'Kontrol ulang pasca rawat inap opname DHF evaluasi trombosit & kondisi umum.',
        ];

        $followUpResponse = $this->actingAs($this->patientUser)
            ->post(route('patient.appointments.store'), $followUpBookingPayload);

        $followUpAppointment = Appointment::where('patient_id', $this->patient->id)
            ->whereDate('appointment_date', $nextWeekDate)
            ->first();

        $this->assertNotNull($followUpAppointment);
        $followUpResponse->assertRedirect(route('patient.appointments.show', $followUpAppointment));
        $this->assertEquals($nextWeekDate, $followUpAppointment->appointment_date->format('Y-m-d'));
        $this->assertEquals(Appointment::STATUS_CONFIRMED, $followUpAppointment->status);
        $this->assertStringStartsWith('B-', $followUpAppointment->queue_number);

        // Verifikasi riwayat janji temu pasien memuat kedua appointment (hari ini & kontrol minggu depan)
        $appointmentsIndexRes = $this->actingAs($this->patientUser)
            ->get(route('patient.appointments.index'));
        $appointmentsIndexRes->assertStatus(200);
        $appointmentsIndexRes->assertSee($appointment1->booking_code);
        $appointmentsIndexRes->assertSee($followUpAppointment->booking_code);
    }
}
