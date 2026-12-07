<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdmitPatientRequest;
use App\Http\Requests\DischargePatientRequest;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Surgery;
use App\Models\SurgeryRecovery;
use App\Models\Ward;
use App\Services\InpatientService;
use App\Services\SurgeryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NurseController extends Controller
{
    public function __construct(
        protected InpatientService $inpatientService,
        protected SurgeryService $surgeryService
    ) {}

    public function index(): View
    {
        $today = date('Y-m-d');

        $activeQueues = Queue::where('queue_date', $today)
            ->whereIn('status', [Queue::STATUS_WAITING, Queue::STATUS_CALLED])
            ->with(['appointment.patient', 'clinic', 'doctor'])
            ->orderBy('sequence')
            ->get();

        $activeAdmissions = Admission::where('status', Admission::STATUS_ACTIVE)
            ->with(['patient', 'doctor.user', 'bed.room.ward'])
            ->latest('admission_date')
            ->get();

        $availableBedsCount = Bed::where('status', Bed::STATUS_AVAILABLE)->count();
        $occupiedBedsCount = Bed::where('status', Bed::STATUS_OCCUPIED)->count();
        $totalBedsCount = Bed::count();

        $wards = Ward::with(['rooms.beds'])->get();
        $doctors = Doctor::where('status', 'ACTIVE')->with('user')->get();
        $patients = Patient::orderBy('full_name')->get();

        // Surgeries needing nurse attention (PRE_OP or RECOVERY / PACU)
        $pacuSurgeries = Surgery::whereIn('status', [Surgery::STATUS_PRE_OP, Surgery::STATUS_IN_PROGRESS, Surgery::STATUS_RECOVERY])
            ->with(['patient', 'doctor.user', 'operatingRoom', 'recovery'])
            ->latest()
            ->take(10)
            ->get();

        return view('staff.nurse.index', compact(
            'activeQueues',
            'activeAdmissions',
            'availableBedsCount',
            'occupiedBedsCount',
            'totalBedsCount',
            'wards',
            'doctors',
            'patients',
            'pacuSurgeries'
        ));
    }

    public function showAdmission(Admission $admission): View
    {
        $admission->load([
            'patient',
            'doctor.user',
            'bed.room.ward',
            'doctorVisits.doctor.user',
            'nursingRecords.nurse',
            'inpatientMedications.medicine',
            'inpatientMedications.nurse',
        ]);

        $medicines = Medicine::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get();
        $availableBeds = Bed::where('status', Bed::STATUS_AVAILABLE)->with('room.ward')->get();

        return view('staff.nurse.admissions.show', compact('admission', 'medicines', 'availableBeds'));
    }

    public function storeNursingRecord(Request $request, Admission $admission): RedirectResponse
    {
        $validated = $request->validate([
            'record_datetime' => ['required', 'date'],
            'shift' => ['required', 'in:MORNING,AFTERNOON,NIGHT'],
            'patient_condition' => ['nullable', 'string'],
            'systolic' => ['nullable', 'integer', 'min:40', 'max:300'],
            'diastolic' => ['nullable', 'integer', 'min:20', 'max:200'],
            'heart_rate' => ['nullable', 'integer', 'min:30', 'max:250'],
            'respiratory_rate' => ['nullable', 'integer', 'min:5', 'max:80'],
            'temperature' => ['nullable', 'numeric', 'min:30', 'max:45'],
            'oxygen_saturation' => ['nullable', 'numeric', 'min:50', 'max:100'],
            'pain_scale' => ['nullable', 'integer', 'min:0', 'max:10'],
            'gcs' => ['nullable', 'string', 'max:20'],
            'nursing_assessment' => ['nullable', 'string'],
            'nursing_intervention' => ['nullable', 'string'],
            'nursing_evaluation' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->inpatientService->recordNursingCare($admission, $validated, Auth::user());
            return back()->with('success', 'Catatan observasi TTV dan asuhan keperawatan berhasil disimpan.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['nursing' => $e->getMessage()]);
        }
    }

    public function storeMedication(Request $request, Admission $admission): RedirectResponse
    {
        $validated = $request->validate([
            'medicine_id' => ['required', 'exists:medicines,id'],
            'dose_given' => ['required', 'string', 'max:100'],
            'route' => ['required', 'in:ORAL,IV,IM,SC,TOPICAL,INHALATION,RECTAL'],
            'administered_at' => ['required', 'date'],
            'status' => ['required', 'in:GIVEN,SCHEDULED,SKIPPED,HELD'],
            'reason_skipped_or_held' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        try {
            $this->inpatientService->recordMedicationAdministration($admission, $validated, Auth::user());
            return back()->with('success', 'Pemberian obat rawat inap berhasil dicatat.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['medication' => $e->getMessage()]);
        }
    }

    public function transferBed(Request $request, Admission $admission): RedirectResponse
    {
        $request->validate([
            'bed_id' => ['required', 'exists:beds,id'],
        ]);

        $newBed = Bed::findOrFail($request->bed_id);

        try {
            $this->inpatientService->transferBed($admission, $newBed, Auth::user());
            return back()->with('success', "Pasien berhasil dipindahkan ke Bed {$newBed->bed_number} ({$newBed->room->room_class} - {$newBed->room->ward->name}).");
        } catch (\Throwable $e) {
            return back()->withErrors(['transfer' => $e->getMessage()]);
        }
    }

    public function surgeries(Request $request): View
    {
        $query = Surgery::with(['patient', 'doctor.user', 'operatingRoom', 'recovery'])
            ->latest('proposed_date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $surgeries = $query->paginate(15)->withQueryString();

        return view('staff.nurse.surgeries.index', compact('surgeries'));
    }

    public function showSurgery(Surgery $surgery): View
    {
        $surgery->load([
            'patient',
            'doctor.user',
            'anesthesiologist.user',
            'operatingRoom',
            'preop',
            'consent',
            'record',
            'recovery',
            'admission.bed.room.ward',
        ]);

        $activeAdmissions = Admission::where('status', Admission::STATUS_ACTIVE)
            ->where('patient_id', $surgery->patient_id)
            ->get();

        return view('staff.nurse.surgeries.show', compact('surgery', 'activeAdmissions'));
    }

    public function storeRecovery(Request $request, Surgery $surgery): RedirectResponse
    {
        $validated = $request->validate([
            'recovery_status' => ['required', 'in:IN_PACU,STABLE,TRANSFERRED_TO_WARD,TRANSFERRED_TO_ICU,DISCHARGED'],
            'aldrete_score' => ['nullable', 'integer', 'min:0', 'max:10'],
            'consciousness_level' => ['nullable', 'string'],
            'respiration_status' => ['nullable', 'string'],
            'circulation_status' => ['nullable', 'string'],
            'post_op_monitoring_notes' => ['nullable', 'string'],
            'follow_up_plan' => ['nullable', 'string'],
            'discharge_criteria_met' => ['nullable', 'boolean'],
            'vital_signs.blood_pressure' => ['nullable', 'string', 'max:20'],
            'vital_signs.heart_rate' => ['nullable', 'numeric'],
            'vital_signs.respiratory_rate' => ['nullable', 'numeric'],
            'vital_signs.oxygen_saturation' => ['nullable', 'numeric'],
            'transferred_to_admission_id' => ['nullable', 'exists:admissions,id'],
        ]);

        try {
            $this->surgeryService->updateRecovery($surgery, $validated, Auth::user());
            return back()->with('success', 'Monitoring ruang pemulihan (PACU) dan status pasien berhasil diperbarui.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['recovery' => $e->getMessage()]);
        }
    }

    public function admit(AdmitPatientRequest $request): RedirectResponse
    {
        $doctor = Doctor::findOrFail($request->input('doctor_id'));

        try {
            $admission = $this->inpatientService->admitPatient($request->validated(), $doctor, Auth::user());
            return back()->with('success', "Pasien {$admission->patient->full_name} berhasil ditempatkan di Bed {$admission->bed->bed_number} (No: {$admission->admission_number}).");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['admit' => $e->getMessage()]);
        }
    }

    public function discharge(DischargePatientRequest $request, Admission $admission): RedirectResponse
    {
        try {
            $this->inpatientService->dischargePatient($admission, $request->validated(), Auth::user());
            return back()->with('success', "Pasien {$admission->patient->full_name} telah dipulangkan dan Bed {$admission->bed->bed_number} kini tersedia.");
        } catch (\Throwable $e) {
            return back()->withErrors(['discharge' => $e->getMessage()]);
        }
    }

    public function destroy(Admission $admission): RedirectResponse
    {
        $num = $admission->admission_number;
        if ($admission->status === Admission::STATUS_ACTIVE) {
            return back()->withErrors(['delete' => 'Pasien masih aktif di rawat inap. Silakan pulangkan (discharge) terlebih dahulu sebelum menghapus riwayat.']);
        }
        $admission->delete();
        return back()->with('success', "Riwayat rawat inap {$num} berhasil dihapus.");
    }
}
