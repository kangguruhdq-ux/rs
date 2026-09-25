<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function index(): View
    {
        $patient = Auth::user()->patient;

        $prescriptions = Prescription::where('patient_id', $patient->id)
            ->with(['doctor', 'items.medicine', 'dispensedBy'])
            ->latest()
            ->paginate(10);

        return view('patient.prescriptions.index', compact('prescriptions'));
    }

    public function show(Prescription $prescription): View
    {
        Gate::authorize('view', $prescription);

        $prescription->load(['doctor', 'items.medicine', 'dispensedBy', 'medicalRecord']);

        return view('patient.prescriptions.show', compact('prescription'));
    }
}
