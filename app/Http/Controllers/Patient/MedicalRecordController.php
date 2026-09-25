<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MedicalRecordController extends Controller
{
    public function index(): View
    {
        $patient = Auth::user()->patient;

        $records = MedicalRecord::where('patient_id', $patient->id)
            ->with(['doctor', 'prescriptions.items.medicine'])
            ->latest('visit_date')
            ->paginate(10);

        return view('patient.medical-records.index', compact('records'));
    }

    public function show(MedicalRecord $medicalRecord): View
    {
        Gate::authorize('view', $medicalRecord);

        $medicalRecord->load(['doctor', 'prescriptions.items.medicine', 'labOrders.result.items', 'radiologyOrders.result', 'versions']);

        return view('patient.medical-records.show', ['record' => $medicalRecord]);
    }
}
