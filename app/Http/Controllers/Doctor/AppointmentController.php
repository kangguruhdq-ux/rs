<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Queue;
use App\Services\LaboratoryService;
use App\Services\MedicalRecordService;
use App\Services\PharmacyService;
use App\Services\QueueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AppointmentController extends Controller
{
    public function __construct(
        protected MedicalRecordService $recordService,
        protected PharmacyService $pharmacyService,
        protected LaboratoryService $labService,
        protected \App\Services\RadiologyService $radiologyService,
        protected QueueService $queueService
    ) {}

    public function index(Request $request): View
    {
        $doctor = Auth::user()->doctor;

        $query = Appointment::where('doctor_id', $doctor->id)
            ->with(['patient', 'clinic', 'queue'])
            ->orderBy('appointment_date', 'desc')
            ->orderBy('appointment_time', 'asc');

        if ($date = $request->input('date')) {
            $query->where('appointment_date', $date);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $appointments = $query->paginate(15)->withQueryString();

        return view('doctor.appointments.index', compact('appointments'));
    }

    public function show(Appointment $appointment): View
    {
        Gate::authorize('view', $appointment);

        $appointment->load(['patient.medicalRecords' => fn($q) => $q->latest()->take(5), 'clinic', 'queue', 'medicalRecord.prescriptions.items.medicine', 'medicalRecord.labOrders.result']);

        return view('doctor.appointments.show', compact('appointment'));
    }

    /**
     * Open Clinical Examination / Consultation Workstation
     */
    public function consult(Appointment $appointment): View
    {
        Gate::authorize('consult', $appointment);

        // Transition queue to SERVING
        if ($appointment->queue && $appointment->queue->status !== Queue::STATUS_SERVING) {
            $this->queueService->serveQueue($appointment->queue, Auth::user());
        }

        $medicines = Medicine::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get();
        $patientHistory = $appointment->patient->medicalRecords()->with(['doctor', 'prescriptions.items.medicine'])->latest('visit_date')->take(5)->get();

        return view('doctor.appointments.consult', compact('appointment', 'medicines', 'patientHistory'));
    }

    /**
     * Submit Clinical Consultation (Record + Prescription + Lab Order)
     */
    public function storeConsultation(Request $request, Appointment $appointment): RedirectResponse
    {
        Gate::authorize('consult', $appointment);

        $validated = $request->validate([
            'chief_complaint' => ['required', 'string', 'min:3'],
            'vital_signs.blood_pressure' => ['nullable', 'string', 'max:20'],
            'vital_signs.heart_rate' => ['nullable', 'numeric'],
            'vital_signs.temperature' => ['nullable', 'numeric'],
            'vital_signs.respiratory_rate' => ['nullable', 'numeric'],
            'vital_signs.weight' => ['nullable', 'numeric'],
            'physical_examination' => ['nullable', 'string'],
            'diagnosis' => ['required', 'string', 'min:3'],
            'treatment' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
            // Prescription items
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*.medicine_id' => ['required', 'exists:medicines,id'],
            'prescriptions.*.dosage' => ['required', 'string'],
            'prescriptions.*.frequency' => ['required', 'string'],
            'prescriptions.*.duration' => ['required', 'string'],
            'prescriptions.*.instruction' => ['nullable', 'string'],
            'prescriptions.*.quantity' => ['required', 'integer', 'min:1'],
            // Lab items
            'lab_tests' => ['nullable', 'array'],
            'lab_tests.*' => ['required', 'string'],
            'lab_notes' => ['nullable', 'string'],
            // Radiology order
            'radiology_exam' => ['nullable', 'string', 'max:150'],
            'radiology_priority' => ['nullable', 'in:ROUTINE,URGENT,STAT'],
            'radiology_notes' => ['nullable', 'string'],
        ]);

        $doctor = Auth::user()->doctor;

        try {
            DB::transaction(function () use ($validated, $appointment, $doctor) {
                // 1. Create Medical Record
                $recordData = [
                    'patient_id' => $appointment->patient_id,
                    'appointment_id' => $appointment->id,
                    'visit_date' => $appointment->appointment_date->format('Y-m-d'),
                    'chief_complaint' => $validated['chief_complaint'],
                    'vital_signs' => $validated['vital_signs'] ?? null,
                    'physical_examination' => $validated['physical_examination'] ?? null,
                    'diagnosis' => $validated['diagnosis'],
                    'treatment' => $validated['treatment'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'follow_up_date' => $validated['follow_up_date'] ?? null,
                ];

                $medicalRecord = $this->recordService->createRecord($recordData, $doctor, Auth::user());

                // 2. Create Prescription if provided
                if (! empty($validated['prescriptions'])) {
                    $rxData = [
                        'patient_id' => $appointment->patient_id,
                        'medical_record_id' => $medicalRecord->id,
                        'notes' => 'Resep rawat jalan',
                        'items' => $validated['prescriptions'],
                    ];
                    $this->pharmacyService->createPrescription($rxData, $doctor, Auth::user());
                }

                // 3. Create Lab Order if provided
                if (! empty($validated['lab_tests'])) {
                    $labItems = array_map(function ($testName) {
                        return ['test_name' => $testName, 'price' => 75000];
                    }, $validated['lab_tests']);

                    $labData = [
                        'patient_id' => $appointment->patient_id,
                        'medical_record_id' => $medicalRecord->id,
                        'clinical_notes' => $validated['lab_notes'] ?? null,
                        'items' => $labItems,
                    ];
                    $this->labService->createOrder($labData, $doctor, Auth::user());
                }

                // 4. Create Radiology Order if provided
                if (! empty($validated['radiology_exam'])) {
                    $radData = [
                        'patient_id' => $appointment->patient_id,
                        'doctor_id' => $doctor->id,
                        'medical_record_id' => $medicalRecord->id,
                        'exam_type' => $validated['radiology_exam'],
                        'priority' => $validated['radiology_priority'] ?? 'ROUTINE',
                        'clinical_indication' => $validated['radiology_notes'] ?? ($validated['diagnosis'] . ' - ' . $validated['chief_complaint']),
                    ];
                    $this->radiologyService->createOrder($radData, $doctor, Auth::user());
                }

                // 5. Complete queue
                if ($appointment->queue) {
                    $this->queueService->completeQueue($appointment->queue, Auth::user());
                }
            });

            return redirect()->route('doctor.dashboard')
                ->with('success', "Konsultasi untuk pasien {$appointment->patient->full_name} telah selesai disimpan.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['consultation' => $e->getMessage()]);
        }
    }

    public function destroy(Appointment $appointment): RedirectResponse
    {
        Gate::authorize('view', $appointment);

        $code = $appointment->booking_code;
        $appointment->delete();

        return redirect()->route('doctor.appointments.index')->with('success', "Riwayat janji temu {$code} berhasil dihapus.");
    }
}
