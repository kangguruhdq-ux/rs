<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Prescription;
use App\Services\PharmacyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    public function __construct(protected PharmacyService $pharmacyService) {}

    public function index(Request $request): View
    {
        $status = $request->input('status', 'PENDING');

        $prescriptions = Prescription::where('status', $status)
            ->with(['patient', 'doctor', 'items.medicine'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'pending' => Prescription::where('status', Prescription::STATUS_PENDING)->count(),
            'dispensed' => Prescription::where('status', Prescription::STATUS_DISPENSED)->count(),
        ];

        return view('staff.pharmacy.index', compact('prescriptions', 'status', 'counts'));
    }

    public function show(Prescription $prescription): View
    {
        $prescription->load(['patient', 'doctor', 'items.medicine', 'dispensedBy', 'medicalRecord']);
        return view('staff.pharmacy.show', compact('prescription'));
    }

    public function dispense(Prescription $prescription): RedirectResponse
    {
        try {
            $this->pharmacyService->dispensePrescription($prescription, Auth::user());
            return redirect()->route('staff.pharmacy.index')
                ->with('success', "Resep {$prescription->prescription_number} telah berhasil diserahkan dan stok obat telah diperbarui.");
        } catch (\Throwable $e) {
            return back()->withErrors(['dispense' => $e->getMessage()]);
        }
    }

    public function inventory(Request $request): View
    {
        $query = Medicine::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'LIKE', "%{$search}%")->orWhere('sku', 'LIKE', "%{$search}%");
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        }

        $medicines = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('staff.pharmacy.inventory', compact('medicines'));
    }

    public function adjustStock(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', 'in:RECEIVE,DISPENSE,RETURN,DAMAGE,EXPIRED,ADJUSTMENT'],
            'quantity' => ['required', 'integer', 'not_in:0'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->pharmacyService->adjustStock(
                $medicine,
                $validated['type'],
                $validated['quantity'],
                $validated['reference_number'] ?? null,
                $validated['notes'] ?? null,
                Auth::user()
            );

            return back()->with('success', "Stok obat {$medicine->name} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return back()->withErrors(['stock' => $e->getMessage()]);
        }
    }
}
