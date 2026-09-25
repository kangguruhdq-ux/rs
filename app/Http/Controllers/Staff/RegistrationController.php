<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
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

        $queues = $query->orderBy('sequence')->get();

        $clinics = Clinic::where('is_active', true)->get();
        $doctors = Doctor::where('status', 'ACTIVE')->get();

        $todayAppointments = Appointment::where('appointment_date', $today)
            ->with(['patient', 'clinic', 'doctor'])
            ->orderBy('appointment_time')
            ->get();

        return view('staff.registration.index', compact('queues', 'clinics', 'doctors', 'todayAppointments', 'clinicId'));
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
        ]);

        $validated['appointment_date'] = date('Y-m-d');
        $validated['appointment_time'] = date('H:i');

        try {
            $appointment = $this->appointmentService->createAppointment($validated, Auth::user());
            // Immediately check-in for walk-in patient
            $this->appointmentService->checkInAppointment($appointment, Auth::user());

            return back()->with('success', "Pendaftaran walk-in berhasil! Nomor antrean: {$appointment->queue_number}.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['walkin' => $e->getMessage()]);
        }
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
}
