<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\InvoiceItem;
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
            ]);

            // 4. Update bed status
            $bed->update(['status' => Bed::STATUS_OCCUPIED]);

            AuditLog::record('INPATIENT_ADMITTED', $admission, null, [
                'admission_number' => $admissionNumber,
                'bed_number' => $bed->bed_number,
                'patient_id' => $patientId,
            ], $actor->id);

            return $admission;
        });
    }

    /**
     * Discharge patient from inpatient care, calculate stay charges and free the bed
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
            ], $actor->id);

            return $lockedAdm;
        });
    }
}
