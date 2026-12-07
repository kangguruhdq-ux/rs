<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Services\PharmacyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PrescriptionController extends Controller
{
    public function __construct(protected PharmacyService $pharmacyService) {}

    public function index(Request $request): View
    {
        $doctor = Auth::user()->doctor;

        $prescriptions = Prescription::where('doctor_id', $doctor->id)
            ->with(['patient', 'items.medicine', 'dispensedBy'])
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('doctor.prescriptions.index', compact('prescriptions'));
    }

    public function create(Request $request): View
    {
        $patients = Patient::orderBy('full_name')->get(['id', 'patient_number', 'full_name', 'date_of_birth', 'gender']);
        $medicines = Medicine::where('is_active', true)->where('stock', '>', 0)->orderBy('name')->get();
        $selectedPatientId = $request->input('patient_id');

        return view('doctor.prescriptions.create', compact('patients', 'medicines', 'selectedPatientId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $doctor = Auth::user()->doctor;

        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.dosage' => ['required', 'string', 'max:100'],
            'items.*.frequency' => ['required', 'string', 'max:100'],
            'items.*.duration' => ['required', 'string', 'max:50'],
            'items.*.instruction' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            $prescription = $this->pharmacyService->createPrescription([
                'patient_id' => $validated['patient_id'],
                'medical_record_id' => null,
                'notes' => $validated['notes'] ?? 'Resep langsung dari dokter',
                'items' => $validated['items'],
            ], $doctor, Auth::user());

            return redirect()->route('doctor.prescriptions.index')
                ->with('success', "Resep elektronik {$prescription->prescription_number} berhasil dikirim ke antrean Instalasi Farmasi.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['prescription' => $e->getMessage()]);
        }
    }
}
