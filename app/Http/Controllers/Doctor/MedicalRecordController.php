<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\AmendMedicalRecordRequest;
use App\Models\MedicalRecord;
use App\Services\MedicalRecordService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MedicalRecordController extends Controller
{
    public function __construct(protected MedicalRecordService $recordService) {}

    public function index(Request $request): View
    {
        $doctor = Auth::user()->doctor;

        $query = MedicalRecord::where('doctor_id', $doctor->id)
            ->with(['patient', 'prescriptions', 'labOrders'])
            ->latest('visit_date');

        if ($search = $request->input('search')) {
            $query->whereHas('patient', function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('patient_number', 'LIKE', "%{$search}%");
            });
        }

        $records = $query->paginate(15)->withQueryString();

        return view('doctor.medical-records.index', compact('records'));
    }

    public function show(MedicalRecord $medicalRecord): View
    {
        Gate::authorize('view', $medicalRecord);

        $medicalRecord->load(['patient', 'prescriptions.items.medicine', 'labOrders.result.items', 'versions.amendedBy']);

        return view('doctor.medical-records.show', ['record' => $medicalRecord]);
    }

    public function edit(MedicalRecord $medicalRecord): View
    {
        Gate::authorize('update', $medicalRecord);

        return view('doctor.medical-records.edit', ['record' => $medicalRecord]);
    }

    public function update(AmendMedicalRecordRequest $request, MedicalRecord $medicalRecord): RedirectResponse
    {
        Gate::authorize('update', $medicalRecord);

        try {
            $this->recordService->amendRecord(
                $medicalRecord,
                $request->validated(),
                $request->input('amendment_reason'),
                Auth::user()
            );

            return redirect()->route('doctor.medical-records.show', $medicalRecord)
                ->with('success', 'Rekam medis berhasil diperbarui dengan catatan amendemen audit.');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['amend' => $e->getMessage()]);
        }
    }

    public function destroy(MedicalRecord $medicalRecord): RedirectResponse
    {
        Gate::authorize('update', $medicalRecord);

        $recordNumber = $medicalRecord->record_number;
        $medicalRecord->delete();

        \App\Models\AuditLog::record('MEDICAL_RECORD_DELETED', null, ['record_number' => $recordNumber], null, Auth::id());

        return redirect()->route('doctor.medical-records.index')->with('success', "Rekam medis {$recordNumber} berhasil dihapus.");
    }
}
