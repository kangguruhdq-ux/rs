<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\DoctorVisit;
use App\Models\InpatientMedication;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\NursingRecord;
use App\Models\Patient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InpatientService
{
    /**
     * Admit patient to an available bed with atomic locking & anti-collision lock
     */
    public function admitPatient(array $data, Doctor $doctor, User $actor): Admission
    {
        return DB::transaction(function () use ($data, $doctor, $actor) {
            $patientId = (int) $data['patient_id'];
            $bedId = (int) $data['bed_id'];
            $diagnosisInitial = $data['diagnosis_initial'];

            // 1. Lock and verify bed
            $bed = Bed::where('id', $bedId)->lockForUpdate()->firstOrFail();

            if ($bed->status !== Bed::STATUS_AVAILABLE) {
                throw new RuntimeException("Tempat tidur {$bed->bed_number} sedang tidak tersedia (Status: {$bed->status}).");
            }

            // 2. Check no active admission currently locks this bed
            $activeAdmission = Admission::where('bed_id', $bed->id)
                ->where('status', Admission::STATUS_ACTIVE)
                ->lockForUpdate()
                ->first();

            if ($activeAdmission) {
                throw new RuntimeException("Tempat tidur {$bed->bed_number} masih terisi oleh pasien lain.");
            }

            // 3. Generate admission number
            $admissionDate = $data['admission_date'] ?? now();
            $admissionNumber = Admission::generateAdmissionNumber();
            $activeBedLock = "BED_{$bed->id}";

            $admission = Admission::create([
                'admission_number' => $admissionNumber,
                'patient_id' => $patientId,
                'doctor_id' => $doctor->id,
                'bed_id' => $bed->id,
                'active_bed_lock' => $activeBedLock,
                'admission_date' => $admissionDate,
                'diagnosis_initial' => $diagnosisInitial,
                'status' => Admission::STATUS_ACTIVE,
                'admission_source' => $data['admission_source'] ?? Admission::SOURCE_OUTPATIENT,
                'insurance_type' => $data['insurance_type'] ?? 'UMUM',
                'admission_notes' => $data['admission_notes'] ?? null,
            ]);

            // 4. Update bed status
            $bed->update(['status' => Bed::STATUS_OCCUPIED]);

            AuditLog::record('INPATIENT_ADMITTED', $admission, null, [
                'admission_number' => $admissionNumber,
                'bed_number' => $bed->bed_number,
                'patient_id' => $patientId,
                'source' => $admission->admission_source,
            ], $actor->id);

            return $admission;
        });
    }

    /**
     * Record doctor visite (SOAP examination)
     */
    public function recordDoctorVisit(Admission $admission, array $data, Doctor $doctor, User $actor): DoctorVisit
    {
        return DB::transaction(function () use ($admission, $data, $doctor, $actor) {
            $lockedAdm = Admission::where('id', $admission->id)->firstOrFail();

            if ($lockedAdm->status !== Admission::STATUS_ACTIVE) {
                throw new RuntimeException("Tidak dapat mencatat visite pada pasien rawat inap yang sudah tidak aktif.");
            }

            $visit = DoctorVisit::create([
                'admission_id' => $lockedAdm->id,
                'doctor_id' => $doctor->id,
                'visit_datetime' => $data['visit_datetime'] ?? now(),
                'subjective' => $data['subjective'],
                'objective' => $data['objective'],
                'assessment' => $data['assessment'],
                'plan' => $data['plan'],
                'orders' => $data['orders'] ?? null,
                'vital_signs' => $data['vital_signs'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            AuditLog::record('INPATIENT_DOCTOR_VISIT', $lockedAdm, null, [
                'visit_id' => $visit->id,
                'doctor_name' => $doctor->user->name ?? 'Dokter',
            ], $actor->id);

            return $visit;
        });
    }

    /**
     * Record nursing care note & vital signs (TTV)
     */
    public function recordNursingCare(Admission $admission, array $data, User $nurse): NursingRecord
    {
        return DB::transaction(function () use ($admission, $data, $nurse) {
            $lockedAdm = Admission::where('id', $admission->id)->firstOrFail();

            if ($lockedAdm->status !== Admission::STATUS_ACTIVE) {
                throw new RuntimeException("Tidak dapat mencatat asuhan keperawatan pada pasien rawat inap yang sudah tidak aktif.");
            }

            $record = NursingRecord::create([
                'admission_id' => $lockedAdm->id,
                'nurse_id' => $nurse->id,
                'record_datetime' => $data['record_datetime'] ?? now(),
                'shift' => $data['shift'] ?? NursingRecord::SHIFT_MORNING,
                'patient_condition' => $data['patient_condition'] ?? null,
                'systolic' => $data['systolic'] ?? null,
                'diastolic' => $data['diastolic'] ?? null,
                'heart_rate' => $data['heart_rate'] ?? null,
                'respiratory_rate' => $data['respiratory_rate'] ?? null,
                'temperature' => $data['temperature'] ?? null,
                'oxygen_saturation' => $data['oxygen_saturation'] ?? null,
                'pain_scale' => $data['pain_scale'] ?? null,
                'gcs' => $data['gcs'] ?? null,
                'nursing_assessment' => $data['nursing_assessment'] ?? null,
                'nursing_intervention' => $data['nursing_intervention'] ?? null,
                'nursing_evaluation' => $data['nursing_evaluation'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            AuditLog::record('INPATIENT_NURSING_RECORD', $lockedAdm, null, [
                'record_id' => $record->id,
                'shift' => $record->shift,
            ], $nurse->id);

            return $record;
        });
    }

    /**
     * Record inpatient medication administration
     */
    public function recordMedicationAdministration(Admission $admission, array $data, User $nurse): InpatientMedication
    {
        return DB::transaction(function () use ($admission, $data, $nurse) {
            $lockedAdm = Admission::where('id', $admission->id)->firstOrFail();

            if ($lockedAdm->status !== Admission::STATUS_ACTIVE) {
                throw new RuntimeException("Tidak dapat memberikan obat pada pasien rawat inap yang sudah tidak aktif.");
            }

            $med = InpatientMedication::create([
                'admission_id' => $lockedAdm->id,
                'medicine_id' => $data['medicine_id'],
                'prescription_id' => $data['prescription_id'] ?? null,
                'nurse_id' => $nurse->id,
                'administered_at' => $data['administered_at'] ?? now(),
                'dose_given' => $data['dose_given'],
                'route' => $data['route'] ?? 'ORAL',
                'status' => $data['status'] ?? InpatientMedication::STATUS_GIVEN,
                'reason_skipped_or_held' => $data['reason_skipped_or_held'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            AuditLog::record('INPATIENT_MEDICATION_GIVEN', $lockedAdm, null, [
                'medication_id' => $med->id,
                'medicine_id' => $med->medicine_id,
                'dose' => $med->dose_given,
            ], $nurse->id);

            return $med;
        });
    }

    /**
     * Transfer patient to another bed/room
     */
    public function transferBed(Admission $admission, Bed $newBed, User $actor): Admission
    {
        return DB::transaction(function () use ($admission, $newBed, $actor) {
            $lockedAdm = Admission::where('id', $admission->id)->lockForUpdate()->firstOrFail();

            if ($lockedAdm->status !== Admission::STATUS_ACTIVE) {
                throw new RuntimeException("Pasien tidak dalam status rawat inap aktif.");
            }

            $targetBed = Bed::where('id', $newBed->id)->lockForUpdate()->firstOrFail();

            if ($targetBed->id === $lockedAdm->bed_id) {
                return $lockedAdm;
            }

            if ($targetBed->status !== Bed::STATUS_AVAILABLE) {
                throw new RuntimeException("Bed {$targetBed->bed_number} tidak tersedia (Status: {$targetBed->status}).");
            }

            // Free old bed
            $oldBed = Bed::where('id', $lockedAdm->bed_id)->lockForUpdate()->firstOrFail();
            $oldBed->update(['status' => Bed::STATUS_AVAILABLE]);

            // Occupy target bed
            $targetBed->update(['status' => Bed::STATUS_OCCUPIED]);

            // Update admission
            $lockedAdm->update([
                'bed_id' => $targetBed->id,
                'active_bed_lock' => "BED_{$targetBed->id}",
            ]);

            AuditLog::record('INPATIENT_BED_TRANSFERRED', $lockedAdm, ['bed_id' => $oldBed->id], [
                'bed_id' => $targetBed->id,
                'from_bed' => $oldBed->bed_number,
                'to_bed' => $targetBed->bed_number,
            ], $actor->id);

            return $lockedAdm;
        });
    }

    /**
     * Discharge patient from inpatient care, calculate stay charges, set discharge summary and free the bed
     */
    public function dischargePatient(Admission $admission, array $dischargeData, User $actor): Admission
    {
        return DB::transaction(function () use ($admission, $dischargeData, $actor) {
            $lockedAdm = Admission::where('id', $admission->id)->lockForUpdate()->firstOrFail();

            if ($lockedAdm->status !== Admission::STATUS_ACTIVE) {
                throw new RuntimeException("Admission {$lockedAdm->admission_number} sudah tidak berstatus aktif ({$lockedAdm->status}).");
            }

            $bed = Bed::where('id', $lockedAdm->bed_id)->lockForUpdate()->firstOrFail();

            $dischargeDate = $dischargeData['discharge_date'] ?? now();
            $admDate = Carbon::parse($lockedAdm->admission_date);
            $disDate = Carbon::parse($dischargeDate);
            $days = max(1, (int) $admDate->diffInDays($disDate));

            $pricePerDay = (float) $bed->room->price_per_day;
            $totalRoomCharge = $days * $pricePerDay;

            // Free bed
            $bed->update(['status' => Bed::STATUS_AVAILABLE]);

            // Update admission
            $lockedAdm->update([
                'status' => Admission::STATUS_DISCHARGED,
                'discharge_date' => $dischargeDate,
                'diagnosis_discharge' => $dischargeData['diagnosis_discharge'] ?? 'Kondisi membaik dan diizinkan pulang.',
                'discharge_condition' => $dischargeData['discharge_condition'] ?? Admission::CONDITION_IMPROVED,
                'home_instructions' => $dischargeData['home_instructions'] ?? null,
                'follow_up_date' => $dischargeData['follow_up_date'] ?? null,
                'follow_up_doctor_id' => $dischargeData['follow_up_doctor_id'] ?? $lockedAdm->doctor_id,
                'active_bed_lock' => null, // Release unique bed lock
                'discharged_by' => $actor->id,
            ]);

            // Create/update invoice for room stay
            $today = date('Y-m-d');
            $invoice = Invoice::create([
                'invoice_number' => Invoice::generateInvoiceNumber($today),
                'patient_id' => $lockedAdm->patient_id,
                'admission_id' => $lockedAdm->id,
                'issue_date' => $today,
                'due_date' => Carbon::parse($today)->addDays(1)->format('Y-m-d'),
                'subtotal' => $totalRoomCharge,
                'discount' => 0,
                'tax' => 0,
                'total_amount' => $totalRoomCharge,
                'paid_amount' => 0,
                'status' => Invoice::STATUS_ISSUED,
                'notes' => "Biaya Rawat Inap {$bed->room->ward->name} - Kamar {$bed->room->room_number} ({$days} hari)",
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_type' => InvoiceItem::TYPE_BED,
                'item_name' => "Kamar {$bed->room->room_class} ({$bed->room->ward->name}) x {$days} hari",
                'quantity' => $days,
                'unit_price' => $pricePerDay,
                'total_price' => $totalRoomCharge,
            ]);

            AuditLog::record('INPATIENT_DISCHARGED', $lockedAdm, ['status' => Admission::STATUS_ACTIVE], [
                'status' => Admission::STATUS_DISCHARGED,
                'bed_freed' => $bed->bed_number,
                'days' => $days,
                'room_charge' => $totalRoomCharge,
                'condition' => $lockedAdm->discharge_condition,
            ], $actor->id);

            return $lockedAdm;
        });
    }
}
