<?php

namespace App\Console\Commands;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\AppointmentStatusHistory;
use App\Models\Bed;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\MedicalRecord;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\Queue;
use App\Models\Room;
use App\Models\User;
use App\Models\Ward;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SeedDemoHospitalJourney extends Command
{
    protected $signature = 'hospital:seed-journey';
    protected $description = 'Seed the full test journey: patient booking, opname, pharmacy dispensing, and next week follow-up control';

    public function handle(): int
    {
        $this->info('Starting to seed the complete patient journey into MySQL database...');

        DB::transaction(function () {
            $today = Carbon::now('Asia/Jakarta')->format('Y-m-d');
            $nextWeek = Carbon::now('Asia/Jakarta')->addDays(7)->format('Y-m-d');
            $defaultPassword = Hash::make('Password123!');

            // 1. Ensure Patient User: Budi Santoso
            $patientUser = User::updateOrCreate(
                ['email' => 'pasien@neoshospital.com'],
                [
                    'name' => 'Budi Santoso',
                    'username' => 'pasien',
                    'password' => $defaultPassword,
                    'role' => User::ROLE_PATIENT,
                    'phone' => '081234567890',
                    'is_suspended' => false,
                    'email_verified_at' => now(),
                ]
            );

            $patient = Patient::updateOrCreate(
                ['user_id' => $patientUser->id],
                [
                    'patient_number' => 'RM-2026-08899',
                    'nik' => '3171012304850001',
                    'full_name' => 'Budi Santoso',
                    'gender' => 'L',
                    'date_of_birth' => '1985-04-23',
                    'phone' => '081234567890',
                    'address' => 'Jl. Salemba Raya No. 45, Jakarta Pusat',
                    'blood_type' => 'O',
                    'allergy_notes' => 'Tidak ada alergi obat',
                    'emergency_contact_name' => 'Siti Aminah',
                    'emergency_contact_phone' => '081299887711',
                    'emergency_contact_relation' => 'Istri',
                ]
            );

            // 2. Resolve Clinic and Doctor
            $clinic = Clinic::where('slug', 'poli-penyakit-dalam')->first() 
                ?? Clinic::first();

            $doctor = Doctor::where('clinic_id', $clinic->id)->first() 
                ?? Doctor::first();

            $doctorUser = $doctor->user ?? User::where('role', User::ROLE_DOCTOR)->first();

            // Ensure schedule exists for today & next week (same day of week)
            $dayOfWeek = Carbon::now('Asia/Jakarta')->dayOfWeek;
            $schedule = DoctorSchedule::updateOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'clinic_id' => $clinic->id,
                    'day_of_week' => $dayOfWeek,
                ],
                [
                    'start_time' => '08:00:00',
                    'end_time' => '15:00:00',
                    'consultation_duration' => 20,
                    'quota' => 30,
                    'status' => 'ACTIVE',
                ]
            );

            // Staff & Personnel
            $regStaffUser = User::where('role', User::ROLE_REGISTRATION)->first() ?? $patientUser;
            $nurseUser = User::where('role', User::ROLE_NURSE)->first() ?? $patientUser;
            $pharmacyUser = User::where('role', User::ROLE_PHARMACY)->first() ?? $patientUser;

            // 3. APPOINTMENT 1 (Hari ini - Kunjungan Awal Poli & Opname)
            $app1Code = 'BK-' . str_replace('-', '', $today) . '-0101';
            $appointment1 = Appointment::updateOrCreate(
                ['booking_code' => $app1Code],
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'clinic_id' => $clinic->id,
                    'doctor_schedule_id' => $schedule->id,
                    'appointment_date' => $today,
                    'appointment_time' => '08:30:00',
                    'queue_number' => 'B-001',
                    'queue_index' => 1,
                    'complaint' => 'Demam tinggi 4 hari mendadak, lemas berat, mual muntah, nyeri sendi hebat.',
                    'status' => Appointment::STATUS_COMPLETED,
                    'checked_in_at' => Carbon::now('Asia/Jakarta')->subHours(4),
                    'created_by' => $patientUser->id,
                ]
            );

            // Queue 1
            Queue::updateOrCreate(
                ['appointment_id' => $appointment1->id],
                [
                    'clinic_id' => $clinic->id,
                    'doctor_id' => $doctor->id,
                    'queue_date' => $today,
                    'queue_number' => 'B-001',
                    'sequence' => 1,
                    'status' => Queue::STATUS_COMPLETED,
                    'called_at' => Carbon::now('Asia/Jakarta')->subHours(3),
                    'completed_at' => Carbon::now('Asia/Jakarta')->subHours(2),
                ]
            );

            // Status history
            AppointmentStatusHistory::create([
                'appointment_id' => $appointment1->id,
                'from_status' => Appointment::STATUS_CHECKED_IN,
                'to_status' => Appointment::STATUS_COMPLETED,
                'notes' => 'Pemeriksaan dokter spesialis selesai, pasien dirujuk opname dan resep obat diserahkan.',
                'changed_by' => $doctorUser->id,
            ]);

            // 4. REKAM MEDIS ELEKTRONIK (RME) DENGAN KONTROL MINGGU DEPAN
            $mrNumber = 'MR-' . str_replace('-', '', $today) . '-0881';
            $medicalRecord = MedicalRecord::updateOrCreate(
                ['appointment_id' => $appointment1->id],
                [
                    'record_number' => $mrNumber,
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'visit_date' => $today,
                    'chief_complaint' => 'Demam tinggi hari ke-4, hasil lab trombosit 52.000 /uL, hematokrit 44%.',
                    'vital_signs' => [
                        'blood_pressure' => '100/70',
                        'heart_rate' => 98,
                        'temperature' => 39.4,
                        'respiratory_rate' => 20,
                        'weight' => 65,
                    ],
                    'physical_examination' => 'Uji tourniquet (+), petekie di regio ekstremitas atas, mukosa bibir kering, akral hangat.',
                    'diagnosis' => 'Dengue Hemorrhagic Fever (DHF) Grade II - A91',
                    'treatment' => 'Rawat inap intensif (opname), rehidrasi infus RL 20 tpm, observasi hemodinamik ketat.',
                    'notes' => 'Pasien telah diopname di Bangsal Melati Bed 101-A. Kondisi membaik pasca rawat. WAJIB KONTROL MINGGU DEPAN evaluasi darah rutin & trombosit.',
                    'follow_up_date' => $nextWeek, // Jadwal kontrol selanjutnya minggu depan!
                ]
            );

            // 5. RESEP OBAT & FARMASI DISPENSED
            $rxNumber = 'RX-' . str_replace('-', '', $today) . '-0881';
            $prescription = Prescription::updateOrCreate(
                ['medical_record_id' => $medicalRecord->id],
                [
                    'prescription_number' => $rxNumber,
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'dispensed_by' => $pharmacyUser->id,
                    'status' => Prescription::STATUS_DISPENSED,
                    'notes' => 'Resep rawat inap & terapi pemulihan DHF',
                    'dispensed_at' => Carbon::now('Asia/Jakarta')->subHours(1),
                ]
            );

            // Add Medicine Items
            $medicine1 = Medicine::where('name', 'LIKE', '%Paracetamol%')->first() ?? Medicine::first();
            $medicine2 = Medicine::where('name', 'LIKE', '%Amoxicillin%')->first() ?? Medicine::skip(1)->first();

            if ($medicine1) {
                PrescriptionItem::updateOrCreate(
                    ['prescription_id' => $prescription->id, 'medicine_id' => $medicine1->id],
                    [
                        'dosage' => '500 mg',
                        'frequency' => '3x1 tablet',
                        'duration' => '3 hari',
                        'instruction' => 'Diminum sesudah makan bila demam',
                        'quantity' => 10,
                        'unit_price' => $medicine1->price,
                        'total_price' => 10 * $medicine1->price,
                    ]
                );

                // Record Ledger
                MedicineStockMovement::create([
                    'medicine_id' => $medicine1->id,
                    'type' => MedicineStockMovement::TYPE_DISPENSE,
                    'before_stock' => $medicine1->stock,
                    'quantity' => -10,
                    'after_stock' => max(0, $medicine1->stock - 10),
                    'reference_number' => $prescription->prescription_number,
                    'notes' => "Penyerahan resep {$prescription->prescription_number} kepada pasien Budi Santoso",
                    'created_by' => $pharmacyUser->id,
                ]);
            }

            // 6. OPNAME (RAWAT INAP) DI BANGSAL
            $bed = Bed::where('bed_number', '101-A')->first() ?? Bed::first();
            $admNumber = 'ADM-' . str_replace('-', '', $today) . '-0101';

            $admission = Admission::updateOrCreate(
                ['admission_number' => $admNumber],
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'bed_id' => $bed->id,
                    'active_bed_lock' => null, // null because already discharged
                    'admission_date' => Carbon::now('Asia/Jakarta')->subDays(3)->format('Y-m-d 09:00:00'),
                    'discharge_date' => Carbon::now('Asia/Jakarta')->subHours(2)->format('Y-m-d 11:00:00'),
                    'diagnosis_initial' => 'Demam Berdarah Dengue (DHF) Grade II - Trombositopenia 52.000 /uL',
                    'diagnosis_discharge' => 'DHF Grade II fase pemulihan, trombosit naik stabil 168.000 /uL, afebris. Diizinkan pulang & kontrol minggu depan.',
                    'status' => Admission::STATUS_DISCHARGED,
                    'discharged_by' => $nurseUser->id,
                ]
            );

            // Ensure Bed is available for others now
            $bed->update(['status' => Bed::STATUS_AVAILABLE]);

            // 7. INVOICE RAWAT JALAN & OPNAME LUNAS
            $invNumber = 'INV-' . str_replace('-', '', $today) . '-0101';
            $invoice = Invoice::updateOrCreate(
                ['invoice_number' => $invNumber],
                [
                    'patient_id' => $patient->id,
                    'appointment_id' => $appointment1->id,
                    'admission_id' => $admission->id,
                    'issue_date' => $today,
                    'due_date' => $today,
                    'subtotal' => 1650000,
                    'discount' => 0,
                    'tax' => 0,
                    'total_amount' => 1650000,
                    'paid_amount' => 1650000,
                    'status' => Invoice::STATUS_PAID,
                    'notes' => 'Biaya Rawat Inap 3 Hari Bangsal Melati & Konsultasi Spesialis DHF',
                ]
            );

            InvoiceItem::updateOrCreate(
                ['invoice_id' => $invoice->id, 'item_name' => 'Jasa Konsultasi Spesialis Penyakit Dalam'],
                [
                    'item_type' => InvoiceItem::TYPE_CONSULTATION,
                    'quantity' => 1,
                    'unit_price' => 150000,
                    'total_price' => 150000,
                ]
            );

            InvoiceItem::updateOrCreate(
                ['invoice_id' => $invoice->id, 'item_name' => 'Biaya Kamar Rawat Inap Melati (3 Hari)'],
                [
                    'item_type' => InvoiceItem::TYPE_BED,
                    'quantity' => 3,
                    'unit_price' => 450000,
                    'total_price' => 1350000,
                ]
            );

            InvoiceItem::updateOrCreate(
                ['invoice_id' => $invoice->id, 'item_name' => 'Paket Obat Farmasi & Cairan Infus'],
                [
                    'item_type' => InvoiceItem::TYPE_MEDICINE,
                    'quantity' => 1,
                    'unit_price' => 150000,
                    'total_price' => 150000,
                ]
            );

            Payment::updateOrCreate(
                ['invoice_id' => $invoice->id],
                [
                    'payment_number' => 'PAY-' . str_replace('-', '', $today) . '-0101',
                    'payment_method' => 'QRIS',
                    'amount' => 1650000,
                    'payment_date' => Carbon::now('Asia/Jakarta')->subHours(1),
                    'status' => Payment::STATUS_PAID,
                    'transaction_id' => 'TRX-QRIS-DEMO-001',
                    'recorded_by' => $regStaffUser->id,
                ]
            );

            // 8. APPOINTMENT 2: KONTROL SELANJUTNYA MINGGU DEPAN (+7 Hari)
            $app2Code = 'BK-' . str_replace('-', '', $nextWeek) . '-0202';
            $appointment2 = Appointment::updateOrCreate(
                ['booking_code' => $app2Code],
                [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'clinic_id' => $clinic->id,
                    'doctor_schedule_id' => $schedule->id,
                    'appointment_date' => $nextWeek,
                    'appointment_time' => '09:00:00',
                    'queue_number' => 'B-002',
                    'queue_index' => 2,
                    'complaint' => 'Kontrol lanjutan pasca rawat inap opname DHF evaluasi trombosit & kondisi umum.',
                    'status' => Appointment::STATUS_CONFIRMED,
                    'created_by' => $patientUser->id,
                ]
            );

            Queue::updateOrCreate(
                ['appointment_id' => $appointment2->id],
                [
                    'clinic_id' => $clinic->id,
                    'doctor_id' => $doctor->id,
                    'queue_date' => $nextWeek,
                    'queue_number' => 'B-002',
                    'sequence' => 2,
                    'status' => Queue::STATUS_WAITING,
                ]
            );

            AppointmentStatusHistory::create([
                'appointment_id' => $appointment2->id,
                'from_status' => null,
                'to_status' => Appointment::STATUS_CONFIRMED,
                'notes' => 'Pendaftaran janji temu kontrol lanjutan minggu depan berhasil dibuat oleh pasien.',
                'changed_by' => $patientUser->id,
            ]);

            // Initial consultation invoice for next week control
            Invoice::updateOrCreate(
                ['appointment_id' => $appointment2->id],
                [
                    'invoice_number' => 'INV-' . str_replace('-', '', $nextWeek) . '-0202',
                    'patient_id' => $patient->id,
                    'issue_date' => $nextWeek,
                    'due_date' => $nextWeek,
                    'subtotal' => 150000,
                    'discount' => 0,
                    'tax' => 0,
                    'total_amount' => 150000,
                    'paid_amount' => 0,
                    'status' => Invoice::STATUS_ISSUED,
                    'notes' => "Biaya Konsultasi Kontrol {$clinic->name} - {$doctor->full_name}",
                ]
            );
        });

        $this->info('Successfully seeded the full hospital journey into live database!');
        return Command::SUCCESS;
    }
}
