<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Bed;
use App\Models\Room;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InpatientController extends Controller
{
    public function index(): View
    {
        $wards = Ward::with(['rooms.beds.admissions' => fn($q) => $q->where('status', Admission::STATUS_ACTIVE)->with('patient')])->get();
        $activeAdmissions = Admission::where('status', Admission::STATUS_ACTIVE)->with(['patient', 'doctor', 'bed.room.ward'])->latest('admission_date')->get();

        $stats = [
            'total_beds' => Bed::count(),
            'available_beds' => Bed::where('status', Bed::STATUS_AVAILABLE)->count(),
            'occupied_beds' => Bed::where('status', Bed::STATUS_OCCUPIED)->count(),
            'maintenance_beds' => Bed::where('status', Bed::STATUS_MAINTENANCE)->count(),
        ];

        return view('admin.inpatient.index', compact('wards', 'activeAdmissions', 'stats'));
    }

    public function updateBedStatus(Request $request, Bed $bed): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:AVAILABLE,MAINTENANCE,RESERVED'],
        ]);

        if ($bed->status === Bed::STATUS_OCCUPIED && $validated['status'] !== Bed::STATUS_OCCUPIED) {
            return back()->withErrors(['bed' => 'Tempat tidur sedang ditempati pasien. Pulangkan pasien terlebih dahulu.']);
        }

        $bed->update($validated);

        return back()->with('success', "Status Bed {$bed->bed_number} berhasil diubah ke {$bed->status}.");
    }
}
