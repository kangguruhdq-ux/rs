<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\DoctorSchedule;
use App\Models\Queue;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $doctor = Auth::user()->doctor;

        if (! $doctor) {
            abort(403, 'Profil dokter tidak ditemukan untuk akun ini.');
        }

        $today = date('Y-m-d');
        $dayOfWeek = date('w');

        // Today's schedule
        $todaySchedule = DoctorSchedule::where('doctor_id', $doctor->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('status', 'ACTIVE')
            ->first();

        // Waiting queues today
        $waitingQueues = Queue::where('doctor_id', $doctor->id)
            ->where('queue_date', $today)
            ->whereIn('status', [Queue::STATUS_WAITING, Queue::STATUS_CALLED])
            ->with(['appointment.patient', 'clinic'])
            ->orderBy('sequence')
            ->get();

        // Currently serving
        $currentServing = Queue::where('doctor_id', $doctor->id)
            ->where('queue_date', $today)
            ->where('status', Queue::STATUS_SERVING)
            ->with(['appointment.patient', 'clinic'])
            ->first();

        // Completed visits today
        $completedTodayCount = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $today)
            ->where('status', Appointment::STATUS_COMPLETED)
            ->count();

        // All appointments today
        $todayAppointments = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', $today)
            ->with(['patient', 'queue'])
            ->orderBy('appointment_time')
            ->get();

        $pendingQuotaRequests = \App\Models\QuotaRequest::where('doctor_id', $doctor->id)
            ->where('status', \App\Models\QuotaRequest::STATUS_PENDING)
            ->with(['requester', 'clinic'])
            ->get();

        return view('doctor.dashboard', compact(
            'doctor',
            'todaySchedule',
            'waitingQueues',
            'currentServing',
            'completedTodayCount',
            'todayAppointments',
            'pendingQuotaRequests'
        ));
    }

    public function increaseQuota(\Illuminate\Http\Request $request, DoctorSchedule $schedule): \Illuminate\Http\RedirectResponse
    {
        $doctor = Auth::user()->doctor;
        if (! $doctor || $schedule->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah kuota jadwal ini.');
        }

        $validated = $request->validate([
            'additional_quota' => ['required', 'integer', 'min:1', 'max:50'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $beforeQuota = $schedule->quota;
        $schedule->increment('quota', $validated['additional_quota']);

        \App\Models\AuditLog::record(
            'DOCTOR_QUOTA_INCREASED',
            $schedule,
            ['quota' => $beforeQuota],
            [
                'quota' => $schedule->quota,
                'additional' => $validated['additional_quota'],
                'notes' => $validated['notes'] ?? 'ACC Dokter penambahan kuota mandiri',
            ],
            Auth::id()
        );

        return back()->with('success', "Kuota praktik poliklinik berhasil ditambah +{$validated['additional_quota']} pasien (Total kuota baru: {$schedule->quota} pasien).");
    }

    public function approveQuotaRequest(\App\Models\QuotaRequest $quotaRequest): \Illuminate\Http\RedirectResponse
    {
        $doctor = Auth::user()->doctor;
        if (! $doctor || $quotaRequest->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak memiliki hak otorisasi untuk permohonan kuota ini.');
        }

        if ($quotaRequest->requested_by === Auth::id() && ! Auth::user()->isSuperAdmin()) {
            return back()->withErrors(['quota' => 'Pemohon kuota tidak boleh menyetujui permohonannya sendiri.']);
        }

        if ($quotaRequest->status !== \App\Models\QuotaRequest::STATUS_PENDING) {
            return back()->withErrors(['quota' => 'Permohonan kuota ini telah diproses sebelumnya.']);
        }

        \Illuminate\Support\Facades\DB::transaction(function () use ($quotaRequest) {
            $schedule = $quotaRequest->schedule()->lockForUpdate()->firstOrFail();
            $schedule->increment('quota', $quotaRequest->additional_quota);

            $quotaRequest->update([
                'status' => \App\Models\QuotaRequest::STATUS_APPROVED,
                'approved_by' => Auth::id(),
                'approved_at' => now(),
            ]);

            \App\Models\AuditLog::record(
                'QUOTA_REQUEST_APPROVED',
                $quotaRequest,
                ['status' => \App\Models\QuotaRequest::STATUS_PENDING],
                [
                    'status' => \App\Models\QuotaRequest::STATUS_APPROVED,
                    'additional_quota' => $quotaRequest->additional_quota,
                    'new_quota' => $schedule->quota,
                ],
                Auth::id()
            );
        });

        if ($quotaRequest->requester) {
            $quotaRequest->requester->notify(new \App\Notifications\QuotaRequestApprovedNotification($quotaRequest));
        }

        return back()->with('success', "Permohonan penambahan kuota +{$quotaRequest->additional_quota} berhasil disetujui (ACC Dokter).");
    }

    public function rejectQuotaRequest(\Illuminate\Http\Request $request, \App\Models\QuotaRequest $quotaRequest): \Illuminate\Http\RedirectResponse
    {
        $doctor = Auth::user()->doctor;
        if (! $doctor || $quotaRequest->doctor_id !== $doctor->id) {
            abort(403, 'Anda tidak memiliki hak otorisasi untuk permohonan kuota ini.');
        }

        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $quotaRequest->update([
            'status' => \App\Models\QuotaRequest::STATUS_REJECTED,
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        \App\Models\AuditLog::record(
            'QUOTA_REQUEST_REJECTED',
            $quotaRequest,
            ['status' => \App\Models\QuotaRequest::STATUS_PENDING],
            [
                'status' => \App\Models\QuotaRequest::STATUS_REJECTED,
                'reason' => $request->input('rejection_reason'),
            ],
            Auth::id()
        );

        if ($quotaRequest->requester) {
            $quotaRequest->requester->notify(new \App\Notifications\QuotaRequestRejectedNotification($quotaRequest));
        }

        return back()->with('info', "Permohonan penambahan kuota ditolak.");
    }
}
