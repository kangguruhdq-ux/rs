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
}
