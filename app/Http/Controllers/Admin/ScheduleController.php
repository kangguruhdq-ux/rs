<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = DoctorSchedule::with(['doctor', 'clinic'])->orderBy('day_of_week')->orderBy('start_time');

        if ($doctorId = $request->input('doctor_id')) {
            $query->where('doctor_id', $doctorId);
        }

        if ($clinicId = $request->input('clinic_id')) {
            $query->where('clinic_id', $clinicId);
        }

        $schedules = $query->paginate(15)->withQueryString();
        $doctors = Doctor::where('status', 'ACTIVE')->get();
        $clinics = Clinic::where('is_active', true)->get();

        return view('admin.schedules.index', compact('schedules', 'doctors', 'clinics'));
    }

    public function create(): View
    {
        $doctors = Doctor::where('status', 'ACTIVE')->get();
        $clinics = Clinic::where('is_active', true)->get();
        return view('admin.schedules.create', compact('doctors', 'clinics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'consultation_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'quota' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ]);

        // Check overlapping schedule for same doctor on same day
        $overlap = DoctorSchedule::where('doctor_id', $validated['doctor_id'])
            ->where('day_of_week', $validated['day_of_week'])
            ->where('status', 'ACTIVE')
            ->where(function ($q) use ($validated) {
                $q->whereBetween('start_time', [$validated['start_time'], $validated['end_time']])
                  ->orWhereBetween('end_time', [$validated['start_time'], $validated['end_time']]);
            })
            ->exists();

        if ($overlap) {
            return back()->withInput()->withErrors(['schedule' => 'Jadwal dokter ini tumpang tindih (overlapping) dengan jadwal yang sudah ada pada hari yang sama.']);
        }

        $schedule = DoctorSchedule::create($validated);

        AuditLog::record('SCHEDULE_CREATED', $schedule, null, $validated, Auth::id());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function edit(DoctorSchedule $schedule): View
    {
        $doctors = Doctor::where('status', 'ACTIVE')->get();
        $clinics = Clinic::where('is_active', true)->get();
        return view('admin.schedules.edit', compact('schedule', 'doctors', 'clinics'));
    }

    public function update(Request $request, DoctorSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'consultation_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'quota' => ['required', 'integer', 'min:1', 'max:100'],
            'status' => ['required', 'in:ACTIVE,INACTIVE'],
        ]);

        $old = $schedule->toArray();
        $schedule->update($validated);

        AuditLog::record('SCHEDULE_UPDATED', $schedule, $old, $validated, Auth::id());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(DoctorSchedule $schedule): RedirectResponse
    {
        $schedule->delete();

        AuditLog::record('SCHEDULE_DELETED', null, ['id' => $schedule->id], null, Auth::id());

        return redirect()->route('admin.schedules.index')->with('success', 'Jadwal dokter berhasil dihapus.');
    }

    public function approveQuotaRequest(\App\Models\QuotaRequest $quotaRequest): RedirectResponse
    {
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

            AuditLog::record(
                'QUOTA_REQUEST_APPROVED_BY_ADMIN',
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

        return back()->with('success', "Permohonan kuota +{$quotaRequest->additional_quota} berhasil disetujui oleh Supervisor/Admin.");
    }

    public function rejectQuotaRequest(Request $request, \App\Models\QuotaRequest $quotaRequest): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $quotaRequest->update([
            'status' => \App\Models\QuotaRequest::STATUS_REJECTED,
            'rejected_by' => Auth::id(),
            'rejected_at' => now(),
            'rejection_reason' => $request->input('rejection_reason'),
        ]);

        AuditLog::record(
            'QUOTA_REQUEST_REJECTED_BY_ADMIN',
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

        return back()->with('info', "Permohonan penambahan kuota telah ditolak.");
    }

    public function massReschedule(Request $request, DoctorSchedule $schedule): RedirectResponse
    {
        $validated = $request->validate([
            'source_date' => ['required', 'date'],
            'target_date' => ['required', 'date', 'after_or_equal:today'],
            'target_schedule_id' => ['nullable', 'exists:doctor_schedules,id'],
            'target_doctor_id' => ['nullable', 'exists:doctors,id'],
            'reason' => ['required', 'string', 'max:500'],
        ]);

        $affectedAppointments = \App\Models\Appointment::where(function ($q) use ($schedule) {
                $q->where('doctor_schedule_id', $schedule->id)
                  ->orWhere(function ($sub) use ($schedule) {
                      $sub->whereNull('doctor_schedule_id')
                          ->where('doctor_id', $schedule->doctor_id)
                          ->where('clinic_id', $schedule->clinic_id);
                  });
            })
            ->whereDate('appointment_date', $validated['source_date'])
            ->whereIn('status', [\App\Models\Appointment::STATUS_CONFIRMED, \App\Models\Appointment::STATUS_PENDING])
            ->with(['patient.user', 'doctor', 'clinic'])
            ->get();

        if ($affectedAppointments->isEmpty()) {
            return back()->withErrors(['reschedule' => 'Tidak ada janji temu aktif (CONFIRMED/PENDING) pada jadwal dan tanggal tersebut untuk dialihkan.']);
        }

        $targetDoctorId = $validated['target_doctor_id'] ?? $schedule->doctor_id;
        $targetScheduleId = $validated['target_schedule_id'] ?? $schedule->id;

        $count = 0;
        \Illuminate\Support\Facades\DB::transaction(function () use ($affectedAppointments, $validated, $targetDoctorId, $targetScheduleId, &$count) {
            foreach ($affectedAppointments as $appointment) {
                $oldDate = $appointment->appointment_date ? $appointment->appointment_date->format('Y-m-d') : null;
                $appointment->update([
                    'appointment_date' => $validated['target_date'],
                    'doctor_id' => $targetDoctorId,
                    'doctor_schedule_id' => $targetScheduleId,
                ]);

                AuditLog::record(
                    'APPOINTMENT_MASS_RESCHEDULED',
                    $appointment,
                    ['appointment_date' => $oldDate, 'doctor_id' => $appointment->getOriginal('doctor_id')],
                    [
                        'target_date' => $validated['target_date'],
                        'target_doctor_id' => $targetDoctorId,
                        'reason' => $validated['reason'],
                    ],
                    Auth::id()
                );

                if ($appointment->patient && $appointment->patient->user) {
                    $appointment->patient->user->notify(
                        new \App\Notifications\AppointmentRescheduledNotification($appointment, $validated['reason'], $oldDate)
                    );
                }

                $count++;
            }
        });

        return back()->with('success', "Berhasil mengalihkan massal {$count} janji temu ke tanggal {$validated['target_date']}. Notifikasi telah dikirim ke pasien terkait.");
    }
}
