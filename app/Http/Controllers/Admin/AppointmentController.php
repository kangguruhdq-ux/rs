<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Patient;
use App\Services\AppointmentService;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService,
        protected DocumentService $documentService
    ) {}

    public function index(Request $request): View
    {
        $query = Appointment::with(['patient', 'doctor', 'clinic', 'queue'])->latest('appointment_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'LIKE', "%{$search}%")
                  ->orWhere('queue_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('full_name', 'LIKE', "%{$search}%")->orWhere('patient_number', 'LIKE', "%{$search}%"));
            });
        }

        if ($clinicId = $request->input('clinic_id')) {
            $query->where('clinic_id', $clinicId);
        }

        if ($doctorId = $request->input('doctor_id')) {
            $query->where('doctor_id', $doctorId);
        }

        if ($date = $request->input('date')) {
            $query->where('appointment_date', $date);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $appointments = $query->paginate(15)->withQueryString();
        $clinics = Clinic::where('is_active', true)->get();
        $doctors = Doctor::where('status', 'ACTIVE')->get();

        return view('admin.appointments.index', compact('appointments', 'clinics', 'doctors'));
    }

    public function create(): View
    {
        $clinics = Clinic::where('is_active', true)->with(['doctors' => fn($q) => $q->where('status', 'ACTIVE')])->get();
        $patients = Patient::orderBy('full_name')->get();

        return view('admin.appointments.create', compact('clinics', 'patients'));
    }

    public function store(CreateAppointmentRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (empty($data['patient_id'])) {
            return back()->withErrors(['patient_id' => 'Pasien wajib dipilih.']);
        }

        try {
            $appointment = $this->appointmentService->createAppointment($data, Auth::user());
            return redirect()->route('admin.appointments.show', $appointment)
                ->with('success', "Pendaftaran berhasil! No Antrean: {$appointment->queue_number} (Kode: {$appointment->booking_code}).");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }
    }

    public function show(Appointment $appointment): View
    {
        $appointment->load(['patient', 'doctor', 'clinic', 'queue', 'statusHistories.changedBy', 'invoice.items']);
        return view('admin.appointments.show', compact('appointment'));
    }

    public function checkIn(Appointment $appointment): RedirectResponse
    {
        try {
            $this->appointmentService->checkInAppointment($appointment, Auth::user());
            return back()->with('success', "Pasien {$appointment->patient->full_name} berhasil di-check in.");
        } catch (\Throwable $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        $request->validate(['cancellation_reason' => ['required', 'string', 'min:3']]);

        try {
            $this->appointmentService->cancelAppointment($appointment, $request->input('cancellation_reason'), Auth::user());
            return back()->with('success', 'Janji temu berhasil dibatalkan.');
        } catch (\Throwable $e) {
            return back()->withErrors(['cancel' => $e->getMessage()]);
        }
    }

    public function downloadPdf(Appointment $appointment): StreamedResponse
    {
        $document = $this->documentService->generateAppointmentConfirmationPdf($appointment);

        return Storage::disk('local')->download(
            $document->file_path,
            "Bukti_Pendaftaran_{$appointment->booking_code}.pdf",
            ['Content-Type' => 'application/pdf']
        );
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        $code = $appointment->booking_code;

        // Soft delete appointment and its queue if exists
        if ($appointment->queue) {
            $appointment->queue->update(['status' => 'SKIPPED']);
        }
        $appointment->delete();

        \App\Models\AuditLog::record('APPOINTMENT_DELETED', null, ['booking_code' => $code], null, Auth::id());

        return redirect()->route('admin.appointments.index')->with('success', "Riwayat janji temu {$code} berhasil dihapus.");
    }
}
