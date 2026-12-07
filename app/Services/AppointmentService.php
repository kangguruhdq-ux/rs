<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AppointmentStatusHistory;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Setting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

class AppointmentService
{
    /**
     * Create a new appointment with strict concurrency control & anti-double-booking.
     */
    public function createAppointment(array $data, User $actor): Appointment
    {
        return DB::transaction(function () use ($data, $actor) {
            $patientId = (int) $data['patient_id'];
            $doctorId = (int) $data['doctor_id'];
            $clinicId = (int) $data['clinic_id'];
            $appointmentDate = Carbon::parse($data['appointment_date'])->format('Y-m-d');
            $appointmentTime = Carbon::parse($data['appointment_time'])->format('H:i:s');
            $complaint = trim($data['complaint']);
            $scheduleId = $data['doctor_schedule_id'] ?? null;

            // 1. Verify and lock patient
            $patient = Patient::where('id', $patientId)->lockForUpdate()->firstOrFail();

            // Verify patient is not suspended
            if ($patient->user && $patient->user->is_suspended) {
                throw new RuntimeException('Akun pasien ini sedang ditangguhkan dan tidak dapat membuat pendaftaran baru.');
            }

            // 2. Verify doctor and clinic
            $doctor = Doctor::where('id', $doctorId)->where('status', 'ACTIVE')->firstOrFail();
            $clinic = Clinic::where('id', $clinicId)->where('is_active', true)->firstOrFail();

            // 3. Find matching schedule and lock it
            if (! $scheduleId) {
                $carbonDate = Carbon::parse($appointmentDate);
                $dayOfWeek = $carbonDate->dayOfWeek; // 0=Sunday, 1=Monday...
                $matchedSchedule = DoctorSchedule::where('doctor_id', $doctorId)
                    ->where('clinic_id', $clinicId)
                    ->where('day_of_week', $dayOfWeek)
                    ->where('status', 'ACTIVE')
                    ->first();
                if ($matchedSchedule) {
                    $scheduleId = $matchedSchedule->id;
                }
            }

            if ($scheduleId) {
                $schedule = DoctorSchedule::where('id', $scheduleId)
                    ->where('doctor_id', $doctorId)
                    ->where('clinic_id', $clinicId)
                    ->where('status', 'ACTIVE')
                    ->lockForUpdate()
                    ->first();
                $quota = $schedule ? $schedule->quota : 30;
            } else {
                $schedule = null;
                $quota = 30;
            }

            // 4. Anti-double booking: Check if slot is already occupied
            $isAuthorizedStaffOrDoctor = $actor->hasAnyRole([User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_REGISTRATION, User::ROLE_DOCTOR]);
            $hasAccDoctor = !empty($data['acc_doctor']) || !empty($data['allow_overquota']);

            $slotLockKey = sprintf('DOC_%d_%s_%s', $doctorId, $appointmentDate, substr($appointmentTime, 0, 5));

            $existingSlot = Appointment::where('slot_lock_key', $slotLockKey)
                ->whereNotIn('status', [Appointment::STATUS_CANCELLED, Appointment::STATUS_REJECTED])
                ->lockForUpdate()
                ->first();

            if ($existingSlot) {
                if ($isAuthorizedStaffOrDoctor && $hasAccDoctor) {
                    $slotLockKey = sprintf('DOC_%d_%s_%s_ACC_%s', $doctorId, $appointmentDate, substr($appointmentTime, 0, 5), uniqid());
                } else {
                    throw new RuntimeException("Slot waktu {$appointmentTime} pada tanggal {$appointmentDate} sudah terisi oleh pasien lain. Silakan pilih slot lain.");
                }
            }

            // 5. Quota check inside transaction
            $bookedCount = Appointment::where('doctor_id', $doctorId)
                ->whereDate('appointment_date', $appointmentDate)
                ->whereNotIn('status', [Appointment::STATUS_CANCELLED, Appointment::STATUS_REJECTED])
                ->lockForUpdate()
                ->count();

            if ($bookedCount >= $quota) {
                if ($isAuthorizedStaffOrDoctor && $hasAccDoctor) {
                    if ($schedule) {
                        $schedule->increment('quota');
                        $quota = $schedule->quota;
                    }
                    AuditLog::record(
                        'QUOTA_OVERRIDE_APPROVED',
                        $schedule,
                        ['quota' => $quota - 1],
                        [
                            'quota' => $quota,
                            'patient_id' => $patient->id,
                            'acc_notes' => $data['acc_notes'] ?? 'ACC Dokter Poliklinik',
                        ],
                        $actor->id
                    );
                } else {
                    throw new RuntimeException("Kuota pendaftaran dokter ({$quota} pasien) untuk tanggal {$appointmentDate} telah penuh.");
                }
            }

            // 6. Generate collision-safe queue number
            $latestQueue = Queue::where('clinic_id', $clinicId)
                ->whereDate('queue_date', $appointmentDate)
                ->lockForUpdate()
                ->orderBy('sequence', 'desc')
                ->first();

            $nextSequence = $latestQueue ? ($latestQueue->sequence + 1) : 1;
            $prefix = $clinic->queue_prefix ?: 'A';
            $queueNumber = sprintf('%s-%03d', $prefix, $nextSequence);
            $queueLockKey = sprintf('CLINIC_%d_%s_%d', $clinicId, $appointmentDate, $nextSequence);

            // 7. Generate booking code
            $bookingCode = Appointment::generateBookingCode($appointmentDate);

            // 8. Create Appointment record
            $appointment = Appointment::create([
                'booking_code' => $bookingCode,
                'patient_id' => $patient->id,
                'doctor_id' => $doctor->id,
                'clinic_id' => $clinic->id,
                'doctor_schedule_id' => $scheduleId,
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'slot_lock_key' => $slotLockKey,
                'queue_number' => $queueNumber,
                'queue_index' => $nextSequence,
                'complaint' => $complaint,
                'status' => Appointment::STATUS_CONFIRMED,
                'created_by' => $actor->id,
            ]);

            // 9. Create Queue record
            Queue::create([
                'appointment_id' => $appointment->id,
                'clinic_id' => $clinic->id,
                'doctor_id' => $doctor->id,
                'queue_date' => $appointmentDate,
                'queue_number' => $queueNumber,
                'sequence' => $nextSequence,
                'queue_lock_key' => $queueLockKey,
                'status' => Queue::STATUS_WAITING,
            ]);

            // 10. Record status history
            $historyNotes = ($isAuthorizedStaffOrDoctor && $hasAccDoctor)
                ? 'Pendaftaran janji temu berhasil dibuat (Over-Quota / ACC Dokter: ' . ($data['acc_notes'] ?? 'Disetujui Dokter') . ').'
                : 'Pendaftaran janji temu berhasil dibuat.';

            AppointmentStatusHistory::create([
                'appointment_id' => $appointment->id,
                'from_status' => null,
                'to_status' => Appointment::STATUS_CONFIRMED,
                'notes' => $historyNotes,
                'changed_by' => $actor->id,
            ]);

            // 11. Generate initial Consultation Invoice
            $fee = (float) Setting::get('default_consultation_fee', 150000);
            $invoiceNumber = Invoice::generateInvoiceNumber($appointmentDate);

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'patient_id' => $patient->id,
                'appointment_id' => $appointment->id,
                'issue_date' => $appointmentDate,
                'due_date' => Carbon::parse($appointmentDate)->addDays(1)->format('Y-m-d'),
                'subtotal' => $fee,
                'discount' => 0,
                'tax' => 0,
                'total_amount' => $fee,
                'paid_amount' => 0,
                'status' => Invoice::STATUS_ISSUED,
                'notes' => "Biaya Konsultasi {$clinic->name} - {$doctor->full_name}",
            ]);

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_type' => InvoiceItem::TYPE_CONSULTATION,
                'item_name' => "Jasa Konsultasi Dokter ({$clinic->name})",
                'quantity' => 1,
                'unit_price' => $fee,
                'total_price' => $fee,
            ]);

            // 12. Audit log
            AuditLog::record(
                'APPOINTMENT_CREATED',
                $appointment,
                null,
                ['booking_code' => $bookingCode, 'queue_number' => $queueNumber, 'date' => $appointmentDate],
                $actor->id
            );

            return $appointment;
        });
    }

    /**
     * Cancel appointment safely, releasing slot lock and updating queue
     */
    public function cancelAppointment(Appointment $appointment, string $reason, User $actor): Appointment
    {
        return DB::transaction(function () use ($appointment, $reason, $actor) {
            $locked = Appointment::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

            if (in_array($locked->status, [Appointment::STATUS_COMPLETED, Appointment::STATUS_IN_CONSULTATION], true)) {
                throw new RuntimeException('Janji temu yang sudah dalam konsultasi atau selesai tidak dapat dibatalkan.');
            }

            if ($locked->status === Appointment::STATUS_CANCELLED) {
                return $locked;
            }

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Appointment::STATUS_CANCELLED,
                'slot_lock_key' => null, // Release unique constraint for others
                'cancellation_reason' => $reason,
                'cancelled_by' => $actor->id,
            ]);

            // Cancel queue if exists
            if ($locked->queue) {
                $locked->queue->update([
                    'status' => Queue::STATUS_CANCELLED,
                    'queue_lock_key' => null,
                ]);
            }

            // Cancel associated invoice if unpaid
            if ($locked->invoice && $locked->invoice->status === Invoice::STATUS_ISSUED) {
                $locked->invoice->update(['status' => Invoice::STATUS_CANCELLED]);
            }

            AppointmentStatusHistory::create([
                'appointment_id' => $locked->id,
                'from_status' => $oldStatus,
                'to_status' => Appointment::STATUS_CANCELLED,
                'notes' => 'Pembatalan janji temu: ' . $reason,
                'changed_by' => $actor->id,
            ]);

            AuditLog::record(
                'APPOINTMENT_CANCELLED',
                $locked,
                ['status' => $oldStatus],
                ['status' => Appointment::STATUS_CANCELLED, 'reason' => $reason],
                $actor->id
            );

            return $locked;
        });
    }

    /**
     * Check in an appointment (by patient or registration staff)
     */
    public function checkInAppointment(Appointment $appointment, User $actor): Appointment
    {
        return DB::transaction(function () use ($appointment, $actor) {
            $locked = Appointment::where('id', $appointment->id)->lockForUpdate()->firstOrFail();

            if (! in_array($locked->status, [Appointment::STATUS_PENDING, Appointment::STATUS_CONFIRMED], true)) {
                throw new RuntimeException("Tidak dapat check-in untuk appointment dengan status {$locked->status}.");
            }

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Appointment::STATUS_CHECKED_IN,
                'checked_in_at' => now(),
            ]);

            if ($locked->queue) {
                $locked->queue->update([
                    'status' => Queue::STATUS_WAITING,
                ]);
            }

            AppointmentStatusHistory::create([
                'appointment_id' => $locked->id,
                'from_status' => $oldStatus,
                'to_status' => Appointment::STATUS_CHECKED_IN,
                'notes' => 'Pasien telah melakukan check-in di rumah sakit.',
                'changed_by' => $actor->id,
            ]);

            AuditLog::record('APPOINTMENT_CHECKED_IN', $locked, ['status' => $oldStatus], ['status' => Appointment::STATUS_CHECKED_IN], $actor->id);

            return $locked;
        });
    }

    /**
     * Transition appointment state with business rules enforcement
     */
    public function transitionStatus(Appointment $appointment, string $newStatus, ?string $notes, User $actor): Appointment
    {
        $allowedTransitions = [
            Appointment::STATUS_PENDING => [Appointment::STATUS_CONFIRMED, Appointment::STATUS_CANCELLED, Appointment::STATUS_REJECTED],
            Appointment::STATUS_CONFIRMED => [Appointment::STATUS_CHECKED_IN, Appointment::STATUS_CANCELLED, Appointment::STATUS_NO_SHOW],
            Appointment::STATUS_CHECKED_IN => [Appointment::STATUS_IN_CONSULTATION, Appointment::STATUS_CANCELLED, Appointment::STATUS_NO_SHOW],
            Appointment::STATUS_IN_CONSULTATION => [Appointment::STATUS_COMPLETED],
            Appointment::STATUS_COMPLETED => [], // Immutable
            Appointment::STATUS_CANCELLED => [],
            Appointment::STATUS_NO_SHOW => [],
            Appointment::STATUS_REJECTED => [],
        ];

        return DB::transaction(function () use ($appointment, $newStatus, $notes, $actor, $allowedTransitions) {
            $locked = Appointment::where('id', $appointment->id)->lockForUpdate()->firstOrFail();
            $currentStatus = $locked->status;

            if ($currentStatus === $newStatus) {
                return $locked;
            }

            if (! isset($allowedTransitions[$currentStatus]) || ! in_array($newStatus, $allowedTransitions[$currentStatus], true)) {
                throw new InvalidArgumentException("Transisi status dari {$currentStatus} ke {$newStatus} tidak diperbolehkan.");
            }

            $updates = ['status' => $newStatus];
            if ($newStatus === Appointment::STATUS_IN_CONSULTATION) {
                $updates['called_at'] = now();
            } elseif ($newStatus === Appointment::STATUS_COMPLETED) {
                $updates['completed_at'] = now();
            }

            $locked->update($updates);

            AppointmentStatusHistory::create([
                'appointment_id' => $locked->id,
                'from_status' => $currentStatus,
                'to_status' => $newStatus,
                'notes' => $notes ?: "Perubahan status ke {$newStatus}",
                'changed_by' => $actor->id,
            ]);

            AuditLog::record('APPOINTMENT_STATUS_CHANGED', $locked, ['status' => $currentStatus], ['status' => $newStatus], $actor->id);

            return $locked;
        });
    }
}
