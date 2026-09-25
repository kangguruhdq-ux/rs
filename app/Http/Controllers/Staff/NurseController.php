<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdmitPatientRequest;
use App\Http\Requests\DischargePatientRequest;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Ward;
use App\Services\InpatientService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NurseController extends Controller
{
    public function __construct(protected InpatientService $inpatientService) {}

    public function index(): View
    {
        $today = date('Y-m-d');

        $activeQueues = Queue::where('queue_date', $today)
            ->whereIn('status', [Queue::STATUS_WAITING, Queue::STATUS_CALLED])
            ->with(['appointment.patient', 'clinic', 'doctor'])
            ->orderBy('sequence')
            ->get();

        $activeAdmissions = Admission::where('status', Admission::STATUS_ACTIVE)
            ->with(['patient', 'doctor', 'bed.room.ward'])
            ->latest('admission_date')
            ->get();

        $availableBedsCount = Bed::where('status', Bed::STATUS_AVAILABLE)->count();
        $occupiedBedsCount = Bed::where('status', Bed::STATUS_OCCUPIED)->count();
        $totalBedsCount = Bed::count();

        $wards = Ward::with(['rooms.beds'])->get();
        $doctors = Doctor::where('status', 'ACTIVE')->get();
        $patients = Patient::orderBy('full_name')->get();

        return view('staff.nurse.index', compact(
            'activeQueues',
            'activeAdmissions',
            'availableBedsCount',
            'occupiedBedsCount',
            'totalBedsCount',
            'wards',
            'doctors',
            'patients'
        ));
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
