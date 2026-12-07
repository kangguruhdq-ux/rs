<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\QuotaRequest;
use App\Services\AppointmentService;
use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService,
        protected QueueService $queueService
    ) {}

    public function index(Request $request): View
    {
        $today = date('Y-m-d');
        $clinicId = $request->input('clinic_id');

        $query = Queue::where('queue_date', $today)->with(['appointment.patient', 'clinic', 'doctor']);

        if ($clinicId) {
            $query->where('clinic_id', $clinicId);
        }

        $queues = $query->orderByRaw("CASE WHEN priority_type IS NOT NULL AND priority_type != '' THEN 0 ELSE 1 END")
            ->orderBy('sequence')
            ->get();

        $clinics = Clinic::where('is_active', true)->get();
        $doctors = Doctor::where('status', 'ACTIVE')->get();

        $todayAppointments = Appointment::where('appointment_date', $today)
            ->with(['patient', 'clinic', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        $todaySchedules = DoctorSchedule::where('day_of_week', date('w'))
            ->where('status', 'ACTIVE')
            ->with(['doctor', 'clinic'])
            ->get();

        $pendingQuotaRequests = QuotaRequest::where('request_date', $today)
            ->where('status', QuotaRequest::STATUS_PENDING)
            ->with(['doctor', 'clinic', 'requester'])
            ->get();

        return view('staff.registration.index', compact('queues', 'clinics', 'doctors', 'todayAppointments', 'clinicId', 'todaySchedules', 'pendingQuotaRequests'));
    }

    public function checkIn(Appointment $appointment): RedirectResponse
    {
        try {
            $this->appointmentService->checkInAppointment($appointment, Auth::user());
            return back()->with('success', "Pasien {$appointment->patient->full_name} ({$appointment->queue_number}) berhasil di-check in.");
        } catch (\Throwable $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }
    }

    public function callQueue(Queue $queue): RedirectResponse
    {
        try {
            $this->queueService->callSpecific($queue, Auth::user());
            return back()->with('success', "Nomor antrean {$queue->queue_number} sedang dipanggil.");
        } catch (\Throwable $e) {
            return back()->withErrors(['queue' => $e->getMessage()]);
        }
    }

    public function skipQueue(Queue $queue): RedirectResponse
    {
        try {
            $this->queueService->skipQueue($queue, Auth::user());
            return back()->with('info', "Nomor antrean {$queue->queue_number} ditandai tidak hadir (dilewati).");
        } catch (\Throwable $e) {
            return back()->withErrors(['queue' => $e->getMessage()]);
        }
    }

    public function storeWalkin(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'complaint' => ['required', 'string', 'min:3'],
            'acc_doctor' => ['nullable', 'boolean'],
            'acc_notes' => ['nullable', 'string', 'max:255'],
        ]);

        $validated['appointment_date'] = date('Y-m-d');
        $validated['appointment_time'] = date('H:i');

        try {
            $appointment = $this->appointmentService->createAppointment($validated, Auth::user());
            // Immediately check-in for walk-in patient
            $this->appointmentService->checkInAppointment($appointment, Auth::user());

            $accInfo = !empty($validated['acc_doctor']) ? ' (ACC Tambah Kuota Dokter)' : '';
            return back()->with('success', "Pendaftaran walk-in berhasil{$accInfo}! Nomor antrean: {$appointment->queue_number}.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['walkin' => $e->getMessage()]);
        }
    }

    public function increaseQuota(Request $request, DoctorSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'additional_quota' => ['required', 'integer', 'min:1', 'max:50'],
            'acc_notes' => ['nullable', 'string', 'max:255'],
        ]);

        $beforeQuota = $schedule->quota;
        $schedule->increment('quota', $validated['additional_quota']);

        AuditLog::record(
            'SCHEDULE_QUOTA_INCREASED_BY_LOKET',
            $schedule,
            ['quota' => $beforeQuota],
            [
                'quota' => $schedule->quota,
                'additional' => $validated['additional_quota'],
                'acc_notes' => $validated['acc_notes'] ?? 'ACC Dokter Poliklinik',
            ],
            Auth::id()
        );

        return back()->with('success', "Kuota poliklinik {$schedule->clinic->name} ({$schedule->doctor->full_name}) berhasil ditambah +{$validated['additional_quota']} pasien (Total kuota: {$schedule->quota}) atas persetujuan dokter.");
    }

    public function updateQueue(Request $request, Queue $queue): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:WAITING,CALLED,SERVING,COMPLETED,SKIPPED'],
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'clinic_id' => ['nullable', 'exists:clinics,id'],
        ]);

        $queue->update(array_filter($validated));

        if ($request->filled('doctor_id') && $queue->appointment) {
            $queue->appointment->update([
                'doctor_id' => $validated['doctor_id'],
                'clinic_id' => $validated['clinic_id'] ?? $queue->appointment->clinic_id,
            ]);
        }

        return back()->with('success', "Data antrean #{$queue->queue_number} berhasil diperbarui.");
    }

    public function destroyQueue(Queue $queue): RedirectResponse
    {
        $queueNumber = $queue->queue_number;
        $queue->update(['status' => 'SKIPPED']);
        if ($queue->appointment) {
            $queue->appointment->update(['status' => Appointment::STATUS_CANCELLED, 'cancellation_reason' => 'Dibatalkan oleh Petugas Loket Pendaftaran']);
        }
        return back()->with('success', "Antrean #{$queueNumber} berhasil dibatalkan dan dikeluarkan dari antrean aktif.");
    }

    public function markPriority(Request $request, Queue $queue): RedirectResponse
    {
        $validated = $request->validate([
            'priority_type' => ['required', 'in:GERIATRIC,DISABILITY,EMERGENCY_TRIAGE,PEDIATRIC_ACUTE,PREGNANT,VIP'],
            'priority_reason' => ['required', 'string', 'max:255'],
        ]);

        $this->queueService->markPriority($queue, $validated['priority_type'], $validated['priority_reason'], Auth::user());

        return back()->with('success', "Antrean #{$queue->queue_number} berhasil ditandai sebagai pasien prioritas ({$validated['priority_type']}).");
    }

    public function markNoShow(Request $request, Queue $queue): RedirectResponse
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:255'],
        ]);

        $this->queueService->markNoShow($queue, $validated['reason'], Auth::user());

        return back()->with('info', "Antrean #{$queue->queue_number} ditandai Tidak Hadir (No-Show).");
    }

    public function submitQuotaRequest(Request $request, DoctorSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'additional_quota' => ['required', 'integer', 'min:1', 'max:50'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $oldQuota = $schedule->quota;
        $newQuota = $oldQuota + $validated['additional_quota'];

        $quotaRequest = QuotaRequest::create([
            'doctor_schedule_id' => $schedule->id,
            'doctor_id' => $schedule->doctor_id,
            'clinic_id' => $schedule->clinic_id,
            'request_date' => date('Y-m-d'),
            'requested_by' => Auth::id(),
            'reason' => $validated['reason'],
            'old_quota' => $oldQuota,
            'additional_quota' => $validated['additional_quota'],
            'new_quota' => $newQuota,
            'status' => QuotaRequest::STATUS_PENDING,
        ]);

        AuditLog::record(
            'QUOTA_REQUEST_SUBMITTED',
            $quotaRequest,
            ['old_quota' => $oldQuota],
            [
                'additional_quota' => $validated['additional_quota'],
                'new_quota' => $newQuota,
                'reason' => $validated['reason'],
            ],
            Auth::id()
        );

        return back()->with('success', "Permohonan penambahan kuota +{$validated['additional_quota']} pasien telah diajukan ke Dokter / Supervisor (Status: Menunggu Persetujuan).");
    }
}
