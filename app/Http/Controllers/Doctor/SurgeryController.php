<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\OperatingRoom;
use App\Models\Patient;
use App\Models\Surgery;
use App\Models\SurgeryConsent;
use App\Models\SurgeryPreop;
use App\Models\SurgeryRecovery;
use App\Services\SurgeryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SurgeryController extends Controller
{
    public function __construct(protected SurgeryService $surgeryService) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Surgery::class);

        $doctor = Auth::user()->doctor;

        $query = Surgery::with(['patient', 'doctor.user', 'operatingRoom'])
            ->latest('proposed_date');

        if ($doctor && !Auth::user()->isAdmin()) {
            $query->where('doctor_id', $doctor->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('surgery_number', 'LIKE', "%{$search}%")
                  ->orWhere('procedure_name', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('full_name', 'LIKE', "%{$search}%"));
            });
        }

        $surgeries = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Surgery::when($doctor && !Auth::user()->isAdmin(), fn($q) => $q->where('doctor_id', $doctor->id))->count(),
            'requested' => Surgery::when($doctor && !Auth::user()->isAdmin(), fn($q) => $q->where('doctor_id', $doctor->id))->whereIn('status', [Surgery::STATUS_REQUESTED, Surgery::STATUS_PRE_OP])->count(),
            'scheduled' => Surgery::when($doctor && !Auth::user()->isAdmin(), fn($q) => $q->where('doctor_id', $doctor->id))->whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY])->count(),
            'in_progress' => Surgery::when($doctor && !Auth::user()->isAdmin(), fn($q) => $q->where('doctor_id', $doctor->id))->where('status', Surgery::STATUS_IN_PROGRESS)->count(),
            'recovery' => Surgery::when($doctor && !Auth::user()->isAdmin(), fn($q) => $q->where('doctor_id', $doctor->id))->where('status', Surgery::STATUS_RECOVERY)->count(),
            'completed' => Surgery::when($doctor && !Auth::user()->isAdmin(), fn($q) => $q->where('doctor_id', $doctor->id))->where('status', Surgery::STATUS_COMPLETED)->count(),
        ];

        return view('doctor.surgeries.index', compact('surgeries', 'stats'));
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Surgery::class);

        $selectedPatient = null;
        if ($request->filled('patient_id')) {
            $selectedPatient = Patient::find($request->patient_id);
        }

        $appointment = null;
        if ($request->filled('appointment_id')) {
            $appointment = Appointment::with('patient')->find($request->appointment_id);
            if ($appointment && !$selectedPatient) {
                $selectedPatient = $appointment->patient;
            }
        }

        $admission = null;
        if ($request->filled('admission_id')) {
            $admission = Admission::with('patient')->find($request->admission_id);
            if ($admission && !$selectedPatient) {
                $selectedPatient = $admission->patient;
            }
        }

        $patients = Patient::orderBy('full_name')->get();
        $doctors = Doctor::where('status', 'ACTIVE')->with('user')->get();

        return view('doctor.surgeries.create', compact('selectedPatient', 'appointment', 'admission', 'patients', 'doctors'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Surgery::class);

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'procedure_name' => ['required', 'string', 'max:200'],
            'procedure_category' => ['required', 'in:MINOR,MEDIUM,MAJOR,SPECIAL'],
            'indication' => ['nullable', 'string'],
            'diagnosis' => ['required', 'string'],
            'priority' => ['required', 'in:ELECTIVE,URGENT,EMERGENCY'],
            'anesthesia_type' => ['required', 'in:GENERAL,REGIONAL,SPINAL,EPIDURAL,LOCAL,SEDATION'],
            'proposed_date' => ['required', 'date'],
            'estimated_duration_minutes' => ['required', 'integer', 'min:15', 'max:720'],
            'appointment_id' => ['nullable', 'exists:appointments,id'],
            'admission_id' => ['nullable', 'exists:admissions,id'],
            'consenting_person_name' => ['nullable', 'string', 'max:150'],
            'consenting_person_relation' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string'],
        ]);

        $doctor = Auth::user()->doctor ?? Doctor::first();

        try {
            $surgery = $this->surgeryService->requestSurgery($validated, $doctor, Auth::user());
            return redirect()->route('doctor.surgeries.show', $surgery)
                ->with('success', "Permintaan tindakan operasi {$surgery->surgery_number} ({$surgery->procedure_name}) berhasil dibuat.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['surgery' => $e->getMessage()]);
        }
    }

    public function show(Surgery $surgery): View
    {
        Gate::authorize('view', $surgery);

        $surgery->load([
            'patient',
            'doctor.user',
            'anesthesiologist.user',
            'operatingRoom',
            'teamMembers.user',
            'preop.clearedBy',
            'consent.verifiedBy',
            'record.operatorConfirmedBy',
            'recovery.responsibleNurse',
            'admission.bed.room.ward',
        ]);

        return view('doctor.surgeries.show', compact('surgery'));
    }

    public function preop(Surgery $surgery): View
    {
        Gate::authorize('preop', $surgery);

        $surgery->load(['patient', 'preop', 'consent']);

        return view('doctor.surgeries.preop', compact('surgery'));
    }

    public function storePreop(Request $request, Surgery $surgery): RedirectResponse
    {
        Gate::authorize('preop', $surgery);

        $validated = $request->validate([
            'allergies' => ['nullable', 'string'],
            'current_medication' => ['nullable', 'string'],
            'relevant_examination' => ['nullable', 'string'],
            'lab_results_summary' => ['nullable', 'string'],
            'radiology_results_summary' => ['nullable', 'string'],
            'anesthesia_assessment' => ['nullable', 'string'],
            'fasting_hours' => ['nullable', 'integer', 'min:0', 'max:48'],
            'is_fasting_confirmed' => ['nullable', 'boolean'],
            'is_blood_prepared' => ['nullable', 'boolean'],
            'blood_type_and_crossmatch' => ['nullable', 'string', 'max:50'],
            'is_surgical_site_marked' => ['nullable', 'boolean'],
            'is_consent_verified' => ['nullable', 'boolean'],
            'preop_notes' => ['nullable', 'string'],
            'readiness_status' => ['required', 'in:NOT_READY,PENDING_CLEARANCE,READY,CLEARED'],
        ]);

        try {
            $this->surgeryService->updatePreopChecklist($surgery, $validated, Auth::user());
            return redirect()->route('doctor.surgeries.show', $surgery)
                ->with('success', 'Checklist dan asesmen pra-bedah berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['preop' => $e->getMessage()]);
        }
    }

    public function consent(Surgery $surgery): View
    {
        Gate::authorize('view', $surgery);

        $surgery->load(['patient', 'consent']);

        return view('doctor.surgeries.consent', compact('surgery'));
    }

    public function storeConsent(Request $request, Surgery $surgery): RedirectResponse
    {
        Gate::authorize('view', $surgery);

        $validated = $request->validate([
            'consent_status' => ['required', 'in:PENDING,ACCEPTED,DECLINED'],
            'consent_datetime' => ['required', 'date'],
            'consenting_person_name' => ['required', 'string', 'max:150'],
            'consenting_person_relation' => ['required', 'string', 'max:100'],
            'consenting_person_id_number' => ['nullable', 'string', 'max:50'],
            'witness_name' => ['nullable', 'string', 'max:150'],
            'witness_relation' => ['nullable', 'string', 'max:100'],
            'risks_explained' => ['nullable', 'boolean'],
            'alternatives_explained' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->surgeryService->recordConsent($surgery, $validated, Auth::user());
            return redirect()->route('doctor.surgeries.show', $surgery)
                ->with('success', 'Persetujuan tindakan medis (Informed Consent) berhasil disimpan.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['consent' => $e->getMessage()]);
        }
    }

    public function start(Surgery $surgery): RedirectResponse
    {
        Gate::authorize('operate', $surgery);

        try {
            $this->surgeryService->startSurgery($surgery, Auth::user());
            return redirect()->route('doctor.surgeries.record', $surgery)
                ->with('success', 'Tindakan operasi telah dimulai (Status: IN PROGRESS).');
        } catch (\Throwable $e) {
            return back()->withErrors(['operate' => $e->getMessage()]);
        }
    }

    public function record(Surgery $surgery): View
    {
        Gate::authorize('operate', $surgery);

        $surgery->load(['patient', 'record', 'operatingRoom']);

        return view('doctor.surgeries.record', compact('surgery'));
    }

    public function storeRecord(Request $request, Surgery $surgery): RedirectResponse
    {
        Gate::authorize('operate', $surgery);

        $validated = $request->validate([
            'actual_start_time' => ['required', 'date'],
            'actual_end_time' => ['required', 'date', 'after:actual_start_time'],
            'procedure_performed' => ['required', 'string'],
            'findings' => ['nullable', 'string'],
            'procedure_notes' => ['nullable', 'string'],
            'complications' => ['nullable', 'string'],
            'estimated_blood_loss_ml' => ['required', 'integer', 'min:0'],
            'specimen_info' => ['nullable', 'string'],
            'drain_info' => ['nullable', 'string'],
            'implant_info' => ['nullable', 'string'],
            'post_op_instructions' => ['nullable', 'string'],
        ]);

        try {
            $this->surgeryService->saveOperativeRecord($surgery, $validated, Auth::user());
            return redirect()->route('doctor.surgeries.show', $surgery)
                ->with('success', 'Laporan Operasi berhasil disimpan dan pasien dipindahkan ke ruang pemulihan PACU.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['record' => $e->getMessage()]);
        }
    }

    public function cancel(Request $request, Surgery $surgery): RedirectResponse
    {
        Gate::authorize('cancel', $surgery);

        $request->validate([
            'cancellation_reason' => ['required', 'string', 'min:5'],
        ]);

        try {
            $this->surgeryService->cancelSurgery($surgery, $request->cancellation_reason, Auth::user());
            return redirect()->route('doctor.surgeries.show', $surgery)
                ->with('success', "Operasi {$surgery->surgery_number} berhasil dibatalkan.");
        } catch (\Throwable $e) {
            return back()->withErrors(['cancel' => $e->getMessage()]);
        }
    }
}
