<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\LabOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LaboratoryController extends Controller
{
    public function index(): View
    {
        $patient = Auth::user()->patient;

        $orders = LabOrder::where('patient_id', $patient->id)
            ->with(['doctor', 'items', 'result.items'])
            ->latest()
            ->paginate(10);

        return view('patient.laboratory.index', compact('orders'));
    }

    public function show(LabOrder $labOrder): View
    {
        Gate::authorize('view', $labOrder);

        $labOrder->load(['doctor', 'items', 'result.items', 'result.verifiedBy']);

        return view('patient.laboratory.show', ['order' => $labOrder]);
    }
}
