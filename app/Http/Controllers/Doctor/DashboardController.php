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

        return view('doctor.dashboard', compact(
            'doctor',
            'todaySchedule',
            'waitingQueues',
            'currentServing',
            'completedTodayCount',
            'todayAppointments'
        ));
    }
}
