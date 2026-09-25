<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\MedicalRecord;
use App\Models\MedicalRecordVersion;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MedicalRecordService
{
    /**
     * Create initial immutable medical record
     */
    public function createRecord(array $data, Doctor $doctor, User $actor): MedicalRecord
    {
        return DB::transaction(function () use ($data, $doctor, $actor) {
            $patientId = (int) $data['patient_id'];
            $appointmentId = $data['appointment_id'] ?? null;
            $visitDate = $data['visit_date'] ?? date('Y-m-d');

            $patient = Patient::findOrFail($patientId);

            $recordNumber = MedicalRecord::generateRecordNumber($visitDate);

            $record = MedicalRecord::create([
                'record_number' => $recordNumber,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'appointment_id' => $appointmentId,
                'visit_date' => $visitDate,
                'chief_complaint' => $data['chief_complaint'],
                'vital_signs' => $data['vital_signs'] ?? null,
                'physical_examination' => $data['physical_examination'] ?? null,
                'diagnosis' => $data['diagnosis'],
                'treatment' => $data['treatment'] ?? null,
                'notes' => $data['notes'] ?? null,
                'follow_up_date' => $data['follow_up_date'] ?? null,
                'is_amended' => false,
            ]);

            // If linked with appointment, complete the appointment
            if ($appointmentId) {
                $appt = Appointment::find($appointmentId);
                if ($appt && $appt->status !== Appointment::STATUS_COMPLETED) {
                    $appt->update([
                        'status' => Appointment::STATUS_COMPLETED,
                        'completed_at' => now(),
                    ]);
                    if ($appt->queue) {
                        $appt->queue->update([
                            'status' => 'COMPLETED',
                            'completed_at' => now(),
                        ]);
                    }
                }
            }

            AuditLog::record('MEDICAL_RECORD_CREATED', $record, null, [
                'record_number' => $recordNumber,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
            ], $actor->id);

            return $record;
        });
    }

    /**
     * Amend medical record with versioning and immutable audit trail
     */
    public function amendRecord(MedicalRecord $record, array $newData, string $reason, User $actor): MedicalRecord
    {
        return DB::transaction(function () use ($record, $newData, $reason, $actor) {
            $locked = MedicalRecord::where('id', $record->id)->lockForUpdate()->firstOrFail();

            // Snapshot previous state
            $previousData = [
                'chief_complaint' => $locked->chief_complaint,
                'vital_signs' => $locked->vital_signs,
                'physical_examination' => $locked->physical_examination,
                'diagnosis' => $locked->diagnosis,
                'treatment' => $locked->treatment,
                'notes' => $locked->notes,
                'follow_up_date' => $locked->follow_up_date?->format('Y-m-d'),
            ];

            $nextVersionNumber = $locked->versions()->count() + 1;

            MedicalRecordVersion::create([
                'medical_record_id' => $locked->id,
                'version_number' => $nextVersionNumber,
                'amended_by' => $actor->id,
                'amendment_reason' => $reason,
                'previous_data' => $previousData,
            ]);

            $locked->update([
                'chief_complaint' => $newData['chief_complaint'] ?? $locked->chief_complaint,
                'vital_signs' => $newData['vital_signs'] ?? $locked->vital_signs,
                'physical_examination' => $newData['physical_examination'] ?? $locked->physical_examination,
                'diagnosis' => $newData['diagnosis'] ?? $locked->diagnosis,
                'treatment' => $newData['treatment'] ?? $locked->treatment,
                'notes' => $newData['notes'] ?? $locked->notes,
                'follow_up_date' => $newData['follow_up_date'] ?? $locked->follow_up_date,
                'is_amended' => true,
            ]);

            AuditLog::record('MEDICAL_RECORD_AMENDED', $locked, $previousData, [
                'version' => $nextVersionNumber,
                'reason' => $reason,
            ], $actor->id);

            return $locked;
        });
    }
}
