<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class InpatientController extends Controller
{
    public function index(): View
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        $activeAdmission = Admission::where('patient_id', $patient->id)
            ->where('status', Admission::STATUS_ACTIVE)
            ->with(['doctor.user', 'bed.room.ward', 'doctorVisits.doctor.user', 'inpatientMedications.medicine'])
            ->first();

        $pastAdmissions = Admission::where('patient_id', $patient->id)
            ->where('status', '!=', Admission::STATUS_ACTIVE)
            ->with(['doctor.user', 'bed.room.ward'])
            ->latest('discharge_date')
            ->paginate(10);

        return view('patient.inpatient.index', compact('activeAdmission', 'pastAdmissions'));
    }

    public function show(Admission $admission): View
    {
        Gate::authorize('view', $admission);

        $admission->load([
            'doctor.user',
            'bed.room.ward',
            'doctorVisits.doctor.user',
            'inpatientMedications.medicine',
            'surgeries.doctor.user',
            'surgeries.operatingRoom',
        ]);

        return view('patient.inpatient.show', compact('admission'));
    }
}
