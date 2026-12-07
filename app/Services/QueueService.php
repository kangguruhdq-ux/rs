<?php

namespace App\Services;

use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Queue;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class QueueService
{
    /**
     * Call next waiting queue for a clinic/doctor
     */
    public function callNext(Clinic $clinic, ?Doctor $doctor, User $actor): ?Queue
    {
        return DB::transaction(function () use ($clinic, $doctor, $actor) {
            $today = date('Y-m-d');

            $query = Queue::where('clinic_id', $clinic->id)
                ->whereDate('queue_date', $today)
                ->where('status', Queue::STATUS_WAITING)
                ->lockForUpdate()
                ->orderByRaw("CASE WHEN priority_type IS NOT NULL AND priority_type != '' THEN 0 ELSE 1 END")
                ->orderBy('sequence', 'asc');

            if ($doctor) {
                $query->where('doctor_id', $doctor->id);
            }

            $queue = $query->first();

            if (! $queue) {
                return null;
            }

            $queue->update([
                'status' => Queue::STATUS_CALLED,
                'called_at' => now(),
            ]);

            // Link appointment
            if ($queue->appointment) {
                $queue->appointment->update([
                    'called_at' => now(),
                ]);
            }

            AuditLog::record('QUEUE_CALLED', $queue, ['status' => Queue::STATUS_WAITING], ['status' => Queue::STATUS_CALLED], $actor->id);

            return $queue;
        });
    }

    /**
     * Call specific queue number (e.g. recall)
     */
    public function callSpecific(Queue $queue, User $actor): Queue
    {
        return DB::transaction(function () use ($queue, $actor) {
            $locked = Queue::where('id', $queue->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Queue::STATUS_CALLED,
                'called_at' => now(),
            ]);

            AuditLog::record('QUEUE_RECALLED', $locked, ['status' => $oldStatus], ['status' => Queue::STATUS_CALLED], $actor->id);

            return $locked;
        });
    }

    /**
     * Mark queue as actively being served (patient inside doctor room)
     */
    public function serveQueue(Queue $queue, User $actor): Queue
    {
        return DB::transaction(function () use ($queue, $actor) {
            $locked = Queue::where('id', $queue->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Queue::STATUS_SERVING,
                'served_at' => now(),
            ]);

            if ($locked->appointment) {
                $locked->appointment->update([
                    'status' => Appointment::STATUS_IN_CONSULTATION,
                ]);
            }

            AuditLog::record('QUEUE_SERVING', $locked, ['status' => $oldStatus], ['status' => Queue::STATUS_SERVING], $actor->id);

            return $locked;
        });
    }

    /**
     * Complete consultation and queue
     */
    public function completeQueue(Queue $queue, User $actor): Queue
    {
        return DB::transaction(function () use ($queue, $actor) {
            $locked = Queue::where('id', $queue->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Queue::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);

            if ($locked->appointment) {
                $locked->appointment->update([
                    'status' => Appointment::STATUS_COMPLETED,
                    'completed_at' => now(),
                ]);
            }

            AuditLog::record('QUEUE_COMPLETED', $locked, ['status' => $oldStatus], ['status' => Queue::STATUS_COMPLETED], $actor->id);

            return $locked;
        });
    }

    /**
     * Skip absent patient
     */
    public function skipQueue(Queue $queue, User $actor): Queue
    {
        return DB::transaction(function () use ($queue, $actor) {
            $locked = Queue::where('id', $queue->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Queue::STATUS_SKIPPED,
            ]);

            if ($locked->appointment) {
                $locked->appointment->update([
                    'status' => Appointment::STATUS_NO_SHOW,
                ]);
            }

            AuditLog::record('QUEUE_SKIPPED', $locked, ['status' => $oldStatus], ['status' => Queue::STATUS_SKIPPED], $actor->id);

            return $locked;
        });
    }

    /**
     * Set clinical or demographic priority (e.g. Geriatric, Disability, Emergency Triage)
     */
    public function markPriority(Queue $queue, string $priorityType, string $reason, User $actor): Queue
    {
        return DB::transaction(function () use ($queue, $priorityType, $reason, $actor) {
            $locked = Queue::where('id', $queue->id)->lockForUpdate()->firstOrFail();

            $oldPriority = $locked->priority_type;
            $locked->update([
                'priority_type' => strtoupper($priorityType),
                'priority_reason' => $reason,
                'priority_authorized_by' => $actor->id,
                'priority_authorized_at' => now(),
            ]);

            AuditLog::record('QUEUE_PRIORITY_ASSIGNED', $locked, [
                'priority_type' => $oldPriority,
            ], [
                'priority_type' => strtoupper($priorityType),
                'priority_reason' => $reason,
                'authorized_by' => $actor->id,
            ], $actor->id);

            return $locked;
        });
    }

    /**
     * Mark patient as explicit NO_SHOW with auditable reason
     */
    public function markNoShow(Queue $queue, string $reason, User $actor): Queue
    {
        return DB::transaction(function () use ($queue, $reason, $actor) {
            $locked = Queue::where('id', $queue->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $locked->status;
            $locked->update([
                'status' => Queue::STATUS_NO_SHOW,
            ]);

            if ($locked->appointment) {
                $locked->appointment->update([
                    'status' => Appointment::STATUS_NO_SHOW,
                    'cancellation_reason' => "Pasien Tidak Hadir (No-Show): {$reason}",
                ]);
            }

            AuditLog::record('QUEUE_MARKED_NO_SHOW', $locked, ['status' => $oldStatus], [
                'status' => Queue::STATUS_NO_SHOW,
                'reason' => $reason,
            ], $actor->id);

            return $locked;
        });
    }
}
