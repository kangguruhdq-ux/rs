<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreateAppointmentRequest;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\DoctorSchedule;
use App\Services\AppointmentService;
use App\Services\DocumentService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AppointmentController extends Controller
{
    public function __construct(
        protected AppointmentService $appointmentService,
        protected DocumentService $documentService
    ) {}

    public function index(): View
    {
        $patient = Auth::user()->patient;

        $appointments = Appointment::where('patient_id', $patient->id)
            ->with(['doctor', 'clinic', 'queue'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'desc')
            ->paginate(10);

        return view('patient.appointments.index', compact('appointments'));
    }

    public function create(): View
    {
        $clinics = Clinic::where('is_active', true)->with(['doctors' => fn($q) => $q->where('status', 'ACTIVE')])->get();
        return view('patient.appointments.create', compact('clinics'));
    }

    /**
     * AJAX Endpoint: Get schedules and slots for selected doctor and date
     */
    public function getAvailableSlots(Request $request): JsonResponse
    {
        $request->validate([
            'doctor_id' => ['required', 'exists:doctors,id'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'date' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $doctorId = (int) $request->input('doctor_id');
        $clinicId = (int) $request->input('clinic_id');
        $dateStr = $request->input('date');

        $carbonDate = Carbon::parse($dateStr);
        $dayOfWeek = $carbonDate->dayOfWeek; // 0=Sunday, 1=Monday...

        $schedule = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('clinic_id', $clinicId)
            ->where('day_of_week', $dayOfWeek)
            ->where('status', 'ACTIVE')
            ->first();

        if (! $schedule) {
            $alternatives = $this->getAlternativeDates($doctorId, $clinicId, $carbonDate);
            return response()->json([
                'success' => false,
                'message' => 'Dokter tidak memiliki jadwal praktek pada hari ini. Silakan pilih tanggal rekomendasi di bawah:',
                'slots' => [],
                'alternative_dates' => $alternatives,
            ]);
        }

        $slotData = $schedule->getSlotsForDate($dateStr);

        $alternatives = [];
        if ($slotData['quota_reached']) {
            $alternatives = $this->getAlternativeDates($doctorId, $clinicId, $carbonDate);
        }

        return response()->json([
            'success' => true,
            'schedule_id' => $schedule->id,
            'quota' => $slotData['quota'],
            'booked_count' => $slotData['booked_count'],
            'quota_remaining' => $slotData['quota_remaining'],
            'quota_reached' => $slotData['quota_reached'],
            'slots' => $slotData['slots'],
            'alternative_dates' => $alternatives,
        ]);
    }

    protected function getAlternativeDates(int $doctorId, int $clinicId, Carbon $startDate, int $limit = 4): array
    {
        $alternatives = [];
        $schedules = DoctorSchedule::where('doctor_id', $doctorId)
            ->where('clinic_id', $clinicId)
            ->where('status', 'ACTIVE')
            ->get();

        if ($schedules->isEmpty()) {
            return [];
        }

        $dayNamesIndo = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'
        ];
        $monthNamesIndo = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        for ($i = 1; $i <= 28; $i++) {
            $candidateDate = $startDate->copy()->addDays($i);
            $candDayOfWeek = $candidateDate->dayOfWeek;

            $matchingSchedule = $schedules->firstWhere('day_of_week', $candDayOfWeek);
            if ($matchingSchedule) {
                $candDateStr = $candidateDate->format('Y-m-d');
                $candidateSlotData = $matchingSchedule->getSlotsForDate($candDateStr);

                if (! $candidateSlotData['quota_reached'] && $candidateSlotData['quota_remaining'] > 0) {
                    $dayName = $dayNamesIndo[$candDayOfWeek] ?? '';
                    $monthName = $monthNamesIndo[$candidateDate->month] ?? '';
                    $formattedDate = "{$dayName}, {$candidateDate->day} {$monthName} {$candidateDate->year}";

                    $alternatives[] = [
                        'date' => $candDateStr,
                        'formatted_date' => $formattedDate,
                        'time' => substr($matchingSchedule->start_time, 0, 5) . ' - ' . substr($matchingSchedule->end_time, 0, 5) . ' WIB',
                        'quota_remaining' => $candidateSlotData['quota_remaining'],
                        'quota' => $candidateSlotData['quota'],
                    ];

                    if (count($alternatives) >= $limit) {
                        break;
                    }
                }
            }
        }

        return $alternatives;
    }

    public function store(CreateAppointmentRequest $request): RedirectResponse
    {
        $patient = Auth::user()->patient;

        $data = $request->validated();
        $data['patient_id'] = $patient->id;

        try {
            $appointment = $this->appointmentService->createAppointment($data, Auth::user());

            return redirect()->route('patient.appointments.show', $appointment)
                ->with('success', "Pendaftaran berhasil! Nomor antrean Anda: {$appointment->queue_number} (Kode: {$appointment->booking_code}).");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }
    }

    public function show(Appointment $appointment): View
    {
        Gate::authorize('view', $appointment);

        $appointment->load(['doctor', 'clinic', 'queue', 'statusHistories.changedBy', 'invoice.items']);

        return view('patient.appointments.show', compact('appointment'));
    }

    public function cancel(Request $request, Appointment $appointment): RedirectResponse
    {
        Gate::authorize('cancel', $appointment);

        $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:3', 'max:500'],
        ]);

        try {
            $this->appointmentService->cancelAppointment(
                $appointment,
                $request->input('cancellation_reason'),
                Auth::user()
            );

            return back()->with('success', 'Janji temu berhasil dibatalkan.');
        } catch (\Throwable $e) {
            return back()->withErrors(['cancel' => $e->getMessage()]);
        }
    }

    public function checkIn(Appointment $appointment): RedirectResponse
    {
        Gate::authorize('checkIn', $appointment);

        try {
            $this->appointmentService->checkInAppointment($appointment, Auth::user());
            return back()->with('success', 'Check-in berhasil! Silakan menuju ruang tunggu poliklinik.');
        } catch (\Throwable $e) {
            return back()->withErrors(['checkin' => $e->getMessage()]);
        }
    }

    public function downloadPdf(Appointment $appointment): StreamedResponse
    {
        Gate::authorize('view', $appointment);

        $document = $this->documentService->generateAppointmentConfirmationPdf($appointment);

        return Storage::disk('local')->download(
            $document->file_path,
            "Bukti_Pendaftaran_{$appointment->booking_code}.pdf",
            ['Content-Type' => 'application/pdf']
        );
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        Gate::authorize('view', $appointment);

        if (! in_array($appointment->status, [Appointment::STATUS_CANCELLED, Appointment::STATUS_COMPLETED, Appointment::STATUS_NO_SHOW, Appointment::STATUS_REJECTED])) {
            return back()->withErrors(['delete' => 'Hanya janji temu yang telah selesai atau dibatalkan yang dapat dihapus dari riwayat.']);
        }

        $appointment->delete();

        return redirect()->route('patient.appointments.index')->with('success', 'Riwayat janji temu berhasil dihapus dari daftar Anda.');
    }
}
