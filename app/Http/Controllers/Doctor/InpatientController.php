<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Services\InpatientService;
use App\Services\PatientTimelineService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InpatientController extends Controller
{
    public function __construct(
        protected InpatientService $inpatientService,
        protected PatientTimelineService $timelineService
    ) {}

    public function index(Request $request): View
    {
        $doctor = Auth::user()->doctor;

        $query = Admission::with(['patient', 'bed.room.ward', 'doctor.user'])
            ->latest('admission_date');

        if ($request->input('scope') !== 'all' && $doctor) {
            $query->where('doctor_id', $doctor->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', Admission::STATUS_ACTIVE);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('admission_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('full_name', 'LIKE', "%{$search}%")->orWhere('patient_number', 'LIKE', "%{$search}%"));
            });
        }

        $admissions = $query->paginate(15)->withQueryString();

        $stats = [
            'my_active' => Admission::when($doctor, fn($q) => $q->where('doctor_id', $doctor->id))->where('status', Admission::STATUS_ACTIVE)->count(),
            'all_active' => Admission::where('status', Admission::STATUS_ACTIVE)->count(),
            'my_discharged' => Admission::when($doctor, fn($q) => $q->where('doctor_id', $doctor->id))->where('status', Admission::STATUS_DISCHARGED)->count(),
        ];

        return view('doctor.inpatient.index', compact('admissions', 'stats'));
    }

    public function show(Admission $admission): View
    {
        Gate::authorize('view', $admission);

        $admission->load([
            'patient',
            'doctor.user',
            'bed.room.ward',
            'doctorVisits.doctor.user',
            'nursingRecords.nurse',
            'inpatientMedications.medicine',
            'inpatientMedications.nurse',
            'surgeries.doctor.user',
            'surgeries.operatingRoom',
        ]);

        $medicines = Medicine::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get();
        $doctors = Doctor::where('status', 'ACTIVE')->with('user')->get();
        $timeline = $this->timelineService->getTimeline($admission->patient);

        return view('doctor.inpatient.show', compact('admission', 'medicines', 'doctors', 'timeline'));
    }

    public function storeVisit(Request $request, Admission $admission): RedirectResponse
    {
        Gate::authorize('manage', $admission);

        $validated = $request->validate([
            'subjective' => ['required', 'string', 'min:3'],
            'objective' => ['required', 'string', 'min:3'],
            'assessment' => ['required', 'string', 'min:3'],
            'plan' => ['required', 'string', 'min:3'],
            'orders' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
            'vital_signs.blood_pressure' => ['nullable', 'string', 'max:20'],
            'vital_signs.heart_rate' => ['nullable', 'numeric'],
            'vital_signs.temperature' => ['nullable', 'numeric'],
            'vital_signs.respiratory_rate' => ['nullable', 'numeric'],
            'vital_signs.oxygen_saturation' => ['nullable', 'numeric'],
        ]);

        $doctor = Auth::user()->doctor ?? $admission->doctor;

        try {
            $this->inpatientService->recordDoctorVisit($admission, $validated, $doctor, Auth::user());
            return back()->with('success', 'Catatan Visite Dokter (SOAP) berhasil disimpan.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['visite' => $e->getMessage()]);
        }
    }

    public function discharge(Request $request, Admission $admission): RedirectResponse
    {
        Gate::authorize('manage', $admission);

        $validated = $request->validate([
            'discharge_date' => ['required', 'date'],
            'discharge_condition' => ['required', 'in:HEALED,IMPROVED,UNRESOLVED,REFERRED,AGAINST_MEDICAL_ADVICE,DECEASED'],
            'diagnosis_discharge' => ['required', 'string', 'min:3'],
            'home_instructions' => ['nullable', 'string'],
            'follow_up_date' => ['nullable', 'date'],
            'follow_up_doctor_id' => ['nullable', 'exists:doctors,id'],
        ]);

        try {
            $this->inpatientService->dischargePatient($admission, $validated, Auth::user());
            return redirect()->route('doctor.inpatient.index')
                ->with('success', "Pasien {$admission->patient->full_name} berhasil dipulangkan dengan resume medis rawat inap lengkap.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['discharge' => $e->getMessage()]);
        }
    }
}
