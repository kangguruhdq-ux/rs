<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\OperatingRoom;
use App\Models\Surgery;
use App\Models\SurgeryConsent;
use App\Models\SurgeryPreop;
use App\Models\SurgeryRecord;
use App\Models\SurgeryRecovery;
use App\Models\SurgeryTeamMember;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class SurgeryService
{
    /**
     * Create a surgery request initiated by a doctor
     */
    public function requestSurgery(array $data, Doctor $leadDoctor, User $actor): Surgery
    {
        return DB::transaction(function () use ($data, $leadDoctor, $actor) {
            $surgeryNumber = Surgery::generateSurgeryNumber($data['proposed_date'] ?? null);

            $surgery = Surgery::create([
                'surgery_number' => $surgeryNumber,
                'patient_id' => $data['patient_id'],
                'doctor_id' => $leadDoctor->id,
                'appointment_id' => $data['appointment_id'] ?? null,
                'admission_id' => $data['admission_id'] ?? null,
                'procedure_name' => $data['procedure_name'],
                'procedure_category' => $data['procedure_category'] ?? Surgery::CATEGORY_MAJOR,
                'indication' => $data['indication'] ?? null,
                'diagnosis' => $data['diagnosis'],
                'priority' => $data['priority'] ?? Surgery::PRIORITY_ELECTIVE,
                'anesthesia_type' => $data['anesthesia_type'] ?? 'GENERAL',
                'proposed_date' => $data['proposed_date'],
                'estimated_duration_minutes' => $data['estimated_duration_minutes'] ?? 60,
                'status' => Surgery::STATUS_REQUESTED,
                'notes' => $data['notes'] ?? null,
                'requested_by' => $actor->id,
            ]);

            // Initialize default Pre-op record
            SurgeryPreop::create([
                'surgery_id' => $surgery->id,
                'readiness_status' => SurgeryPreop::READINESS_NOT_READY,
            ]);

            // Initialize default Consent record
            SurgeryConsent::create([
                'surgery_id' => $surgery->id,
                'consent_status' => SurgeryConsent::STATUS_PENDING,
                'consenting_person_name' => $data['consenting_person_name'] ?? $surgery->patient->full_name,
                'consenting_person_relation' => $data['consenting_person_relation'] ?? 'Diri Sendiri',
                'risks_explained' => true,
                'alternatives_explained' => true,
            ]);

            // Add Lead Surgeon to team
            SurgeryTeamMember::create([
                'surgery_id' => $surgery->id,
                'user_id' => $leadDoctor->user_id,
                'role' => SurgeryTeamMember::ROLE_LEAD_SURGEON,
                'notes' => 'Dokter Operator Utama',
            ]);

            AuditLog::record('SURGERY_REQUESTED', $surgery, null, [
                'surgery_number' => $surgeryNumber,
                'patient_id' => $surgery->patient_id,
                'procedure_name' => $surgery->procedure_name,
                'priority' => $surgery->priority,
            ], $actor->id);

            return $surgery;
        });
    }

    /**
     * Schedule surgery into an Operating Room with atomic anti-collision overlap check
     */
    public function scheduleSurgery(Surgery $surgery, array $data, User $actor): Surgery
    {
        return DB::transaction(function () use ($surgery, $data, $actor) {
            $lockedSurgery = Surgery::where('id', $surgery->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedSurgery->status, [Surgery::STATUS_COMPLETED, Surgery::STATUS_CANCELLED])) {
                throw new RuntimeException("Operasi dengan status {$lockedSurgery->status} tidak dapat dijadwalkan ulang.");
            }

            $operatingRoomId = (int) $data['operating_room_id'];
            $room = OperatingRoom::where('id', $operatingRoomId)->where('is_active', true)->lockForUpdate()->firstOrFail();

            $startTime = Carbon::parse($data['scheduled_start_time']);
            $duration = (int) ($data['estimated_duration_minutes'] ?? $lockedSurgery->estimated_duration_minutes ?? 60);
            $endTime = isset($data['scheduled_end_time']) 
                ? Carbon::parse($data['scheduled_end_time']) 
                : $startTime->copy()->addMinutes($duration);

            if ($endTime->lessThanOrEqualTo($startTime)) {
                throw new RuntimeException("Waktu selesai operasi harus lebih besar daripada waktu mulai.");
            }

            // DOUBLE-BOOKING CHECK:
            // Ensure no existing active/scheduled surgery in this room overlaps with the requested interval
            $hasOverlap = Surgery::where('operating_room_id', $room->id)
                ->where('id', '!=', $lockedSurgery->id)
                ->whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY, Surgery::STATUS_IN_PROGRESS])
                ->where(function ($query) use ($startTime, $endTime) {
                    $query->where(function ($q) use ($startTime, $endTime) {
                        $q->where('scheduled_start_time', '<', $endTime)
                          ->where('scheduled_end_time', '>', $startTime);
                    });
                })
                ->exists();

            if ($hasOverlap) {
                throw new RuntimeException("Kamar Operasi {$room->name} ({$room->code}) sudah terisi/terjadwal untuk operasi lain pada rentang waktu {$startTime->format('d/m/Y H:i')} s/d {$endTime->format('H:i')}. Silakan pilih waktu atau kamar lain.");
            }

            // Determine status: If preop cleared, set to READY, otherwise SCHEDULED
            $newStatus = Surgery::STATUS_SCHEDULED;
            if ($lockedSurgery->preop && $lockedSurgery->preop->readiness_status === SurgeryPreop::READINESS_CLEARED) {
                $newStatus = Surgery::STATUS_READY;
            }

            $lockedSurgery->update([
                'operating_room_id' => $room->id,
                'scheduled_start_time' => $startTime,
                'scheduled_end_time' => $endTime,
                'estimated_duration_minutes' => $duration,
                'anesthesiologist_id' => $data['anesthesiologist_id'] ?? $lockedSurgery->anesthesiologist_id,
                'status' => $newStatus,
            ]);

            // Add team members if provided
            if (!empty($data['team_members']) && is_array($data['team_members'])) {
                foreach ($data['team_members'] as $member) {
                    if (!empty($member['user_id']) && !empty($member['role'])) {
                        SurgeryTeamMember::updateOrCreate(
                            ['surgery_id' => $lockedSurgery->id, 'user_id' => $member['user_id']],
                            ['role' => $member['role'], 'notes' => $member['notes'] ?? null]
                        );
                    }
                }
            }

            AuditLog::record('SURGERY_SCHEDULED', $lockedSurgery, ['status' => $lockedSurgery->getOriginal('status')], [
                'operating_room' => $room->name,
                'scheduled_start' => $startTime->toDateTimeString(),
                'scheduled_end' => $endTime->toDateTimeString(),
            ], $actor->id);

            return $lockedSurgery;
        });
    }

    /**
     * Update pre-operative assessment and checklist
     */
    public function updatePreopChecklist(Surgery $surgery, array $data, User $actor): SurgeryPreop
    {
        return DB::transaction(function () use ($surgery, $data, $actor) {
            $preop = SurgeryPreop::firstOrNew(['surgery_id' => $surgery->id]);

            $isCleared = ($data['readiness_status'] ?? '') === SurgeryPreop::READINESS_CLEARED;

            $preop->fill([
                'allergies' => $data['allergies'] ?? $preop->allergies,
                'current_medication' => $data['current_medication'] ?? $preop->current_medication,
                'relevant_examination' => $data['relevant_examination'] ?? $preop->relevant_examination,
                'lab_results_summary' => $data['lab_results_summary'] ?? $preop->lab_results_summary,
                'radiology_results_summary' => $data['radiology_results_summary'] ?? $preop->radiology_results_summary,
                'anesthesia_assessment' => $data['anesthesia_assessment'] ?? $preop->anesthesia_assessment,
                'fasting_hours' => $data['fasting_hours'] ?? $preop->fasting_hours,
                'is_fasting_confirmed' => (bool) ($data['is_fasting_confirmed'] ?? $preop->is_fasting_confirmed),
                'is_blood_prepared' => (bool) ($data['is_blood_prepared'] ?? $preop->is_blood_prepared),
                'blood_type_and_crossmatch' => $data['blood_type_and_crossmatch'] ?? $preop->blood_type_and_crossmatch,
                'is_surgical_site_marked' => (bool) ($data['is_surgical_site_marked'] ?? $preop->is_surgical_site_marked),
                'is_consent_verified' => (bool) ($data['is_consent_verified'] ?? $preop->is_consent_verified),
                'preop_notes' => $data['preop_notes'] ?? $preop->preop_notes,
                'readiness_status' => $data['readiness_status'] ?? $preop->readiness_status ?? SurgeryPreop::READINESS_PENDING_CLEARANCE,
                'cleared_at' => $isCleared ? now() : $preop->cleared_at,
                'cleared_by' => $isCleared ? $actor->id : $preop->cleared_by,
            ]);

            $preop->save();

            // Progress surgery status appropriately
            if ($surgery->status === Surgery::STATUS_REQUESTED) {
                $surgery->update(['status' => Surgery::STATUS_PRE_OP]);
            }

            if ($surgery->status === Surgery::STATUS_SCHEDULED && $isCleared) {
                $surgery->update(['status' => Surgery::STATUS_READY]);
            }

            AuditLog::record('SURGERY_PREOP_UPDATED', $surgery, null, [
                'readiness_status' => $preop->readiness_status,
                'cleared' => $isCleared,
            ], $actor->id);

            return $preop;
        });
    }

    /**
     * Record informed consent
     */
    public function recordConsent(Surgery $surgery, array $data, User $actor): SurgeryConsent
    {
        return DB::transaction(function () use ($surgery, $data, $actor) {
            $consent = SurgeryConsent::firstOrNew(['surgery_id' => $surgery->id]);

            $consent->fill([
                'consent_status' => $data['consent_status'] ?? SurgeryConsent::STATUS_ACCEPTED,
                'consent_datetime' => $data['consent_datetime'] ?? now(),
                'consenting_person_name' => $data['consenting_person_name'],
                'consenting_person_relation' => $data['consenting_person_relation'],
                'consenting_person_id_number' => $data['consenting_person_id_number'] ?? null,
                'witness_name' => $data['witness_name'] ?? null,
                'witness_relation' => $data['witness_relation'] ?? null,
                'risks_explained' => (bool) ($data['risks_explained'] ?? true),
                'alternatives_explained' => (bool) ($data['alternatives_explained'] ?? true),
                'notes' => $data['notes'] ?? null,
                'verified_by' => $actor->id,
            ]);

            $consent->save();

            if ($consent->consent_status === SurgeryConsent::STATUS_ACCEPTED && $surgery->preop) {
                $surgery->preop->update(['is_consent_verified' => true]);
            }

            AuditLog::record('SURGERY_CONSENT_RECORDED', $surgery, null, [
                'consent_status' => $consent->consent_status,
                'consenting_person' => $consent->consenting_person_name,
            ], $actor->id);

            return $consent;
        });
    }

    /**
     * Start surgery (move status to IN_PROGRESS)
     */
    public function startSurgery(Surgery $surgery, User $actor): Surgery
    {
        return DB::transaction(function () use ($surgery, $actor) {
            $locked = Surgery::where('id', $surgery->id)->lockForUpdate()->firstOrFail();

            if (!in_array($locked->status, [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY])) {
                throw new RuntimeException("Hanya operasi dengan status SCHEDULED atau READY yang dapat dimulai (Status saat ini: {$locked->status}).");
            }

            $locked->update(['status' => Surgery::STATUS_IN_PROGRESS]);

            AuditLog::record('SURGERY_STARTED', $locked, null, [
                'started_at' => now()->toDateTimeString(),
            ], $actor->id);

            return $locked;
        });
    }

    /**
     * Record Operative Report (Laporan Operasi) & move to RECOVERY
     */
    public function saveOperativeRecord(Surgery $surgery, array $data, User $actor): SurgeryRecord
    {
        return DB::transaction(function () use ($surgery, $data, $actor) {
            $locked = Surgery::where('id', $surgery->id)->lockForUpdate()->firstOrFail();

            $record = SurgeryRecord::firstOrNew(['surgery_id' => $locked->id]);
            $record->fill([
                'actual_start_time' => $data['actual_start_time'],
                'actual_end_time' => $data['actual_end_time'],
                'procedure_performed' => $data['procedure_performed'],
                'findings' => $data['findings'] ?? null,
                'procedure_notes' => $data['procedure_notes'] ?? null,
                'complications' => $data['complications'] ?? null,
                'estimated_blood_loss_ml' => $data['estimated_blood_loss_ml'] ?? 0,
                'specimen_info' => $data['specimen_info'] ?? null,
                'drain_info' => $data['drain_info'] ?? null,
                'implant_info' => $data['implant_info'] ?? null,
                'post_op_instructions' => $data['post_op_instructions'] ?? null,
                'operator_confirmed_at' => now(),
                'operator_confirmed_by' => $actor->id,
            ]);
            $record->save();

            // Progress status to RECOVERY
            $locked->update(['status' => Surgery::STATUS_RECOVERY]);

            // Ensure SurgeryRecovery is initialized
            SurgeryRecovery::firstOrCreate(
                ['surgery_id' => $locked->id],
                [
                    'recovery_status' => SurgeryRecovery::STATUS_IN_PACU,
                    'post_op_monitoring_notes' => 'Pasien masuk ruang pemulihan PACU.',
                    'responsible_nurse_id' => $actor->id,
                ]
            );

            AuditLog::record('SURGERY_RECORD_SAVED', $locked, null, [
                'procedure_performed' => $record->procedure_performed,
                'blood_loss' => $record->estimated_blood_loss_ml,
            ], $actor->id);

            return $record;
        });
    }

    /**
     * Update PACU recovery monitoring
     */
    public function updateRecovery(Surgery $surgery, array $data, User $actor): SurgeryRecovery
    {
        return DB::transaction(function () use ($surgery, $data, $actor) {
            $locked = Surgery::where('id', $surgery->id)->lockForUpdate()->firstOrFail();

            $recovery = SurgeryRecovery::firstOrNew(['surgery_id' => $locked->id]);

            $status = $data['recovery_status'] ?? $recovery->recovery_status ?? SurgeryRecovery::STATUS_IN_PACU;
            $criteriaMet = (bool) ($data['discharge_criteria_met'] ?? ($data['aldrete_score'] ?? 0) >= 8);

            $recovery->fill([
                'recovery_status' => $status,
                'aldrete_score' => $data['aldrete_score'] ?? $recovery->aldrete_score,
                'vital_signs' => $data['vital_signs'] ?? $recovery->vital_signs,
                'consciousness_level' => $data['consciousness_level'] ?? $recovery->consciousness_level,
                'respiration_status' => $data['respiration_status'] ?? $recovery->respiration_status,
                'circulation_status' => $data['circulation_status'] ?? $recovery->circulation_status,
                'post_op_monitoring_notes' => $data['post_op_monitoring_notes'] ?? $recovery->post_op_monitoring_notes,
                'discharge_criteria_met' => $criteriaMet,
                'follow_up_plan' => $data['follow_up_plan'] ?? $recovery->follow_up_plan,
                'responsible_nurse_id' => $actor->id,
                'transferred_to_admission_id' => $data['transferred_to_admission_id'] ?? $recovery->transferred_to_admission_id ?? $locked->admission_id,
                'transferred_at' => in_array($status, [SurgeryRecovery::STATUS_TRANSFERRED_TO_WARD, SurgeryRecovery::STATUS_TRANSFERRED_TO_ICU, SurgeryRecovery::STATUS_DISCHARGED]) ? now() : $recovery->transferred_at,
            ]);

            $recovery->save();

            // When transferred or discharged from recovery, mark surgery COMPLETED
            if (in_array($status, [SurgeryRecovery::STATUS_TRANSFERRED_TO_WARD, SurgeryRecovery::STATUS_TRANSFERRED_TO_ICU, SurgeryRecovery::STATUS_DISCHARGED])) {
                $locked->update(['status' => Surgery::STATUS_COMPLETED]);
            }

            AuditLog::record('SURGERY_RECOVERY_UPDATED', $locked, null, [
                'recovery_status' => $status,
                'aldrete_score' => $recovery->aldrete_score,
            ], $actor->id);

            return $recovery;
        });
    }

    /**
     * Cancel a surgery
     */
    public function cancelSurgery(Surgery $surgery, string $reason, User $actor): Surgery
    {
        return DB::transaction(function () use ($surgery, $reason, $actor) {
            $locked = Surgery::where('id', $surgery->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, [Surgery::STATUS_IN_PROGRESS, Surgery::STATUS_COMPLETED])) {
                throw new RuntimeException("Operasi yang sedang berlangsung atau sudah selesai tidak dapat dibatalkan.");
            }

            $locked->update([
                'status' => Surgery::STATUS_CANCELLED,
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
                'cancelled_by' => $actor->id,
            ]);

            AuditLog::record('SURGERY_CANCELLED', $locked, null, [
                'reason' => $reason,
            ], $actor->id);

            return $locked;
        });
    }
}
