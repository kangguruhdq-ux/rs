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

    public function storeMedicine(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:50', 'unique:medicines,sku'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'batch_number' => ['nullable', 'string', 'max:50'],
            'expiry_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = true;
        $medicine = Medicine::create($validated);

        if ($validated['stock'] > 0) {
            MedicineStockMovement::create([
                'medicine_id' => $medicine->id,
                'movement_type' => 'RECEIVE',
                'quantity' => $validated['stock'],
                'stock_before' => 0,
                'stock_after' => $validated['stock'],
                'notes' => 'Stok awal pendaftaran obat baru',
                'created_by' => Auth::id(),
            ]);
        }

        return back()->with('success', "Obat {$medicine->name} berhasil ditambahkan ke inventaris.");
    }

    public function updateMedicine(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:50', \Illuminate\Validation\Rule::unique('medicines', 'sku')->ignore($medicine->id)],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'batch_number' => ['nullable', 'string', 'max:50'],
            'expiry_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);
        $medicine->update($validated);

        return back()->with('success', "Informasi obat {$medicine->name} berhasil diperbarui.");
    }

    public function destroyMedicine(Medicine $medicine): RedirectResponse
    {
        $name = $medicine->name;

        if ($medicine->prescriptionItems()->exists()) {
            $medicine->update(['is_active' => false]);
            return back()->with('success', "Obat {$name} memiliki riwayat resep, status berhasil dinonaktifkan (arsip aman).");
        }

        $medicine->stockMovements()->delete();
        $medicine->delete();

        return back()->with('success', "Obat {$name} berhasil dihapus dari inventaris.");
    }

    public function destroy(Prescription $prescription): RedirectResponse
    {
        $number = $prescription->prescription_number;

        if ($prescription->status === Prescription::STATUS_DISPENSED) {
            return back()->withErrors(['delete' => 'Resep yang telah diserahkan (DISPENSED) tidak dapat dihapus untuk menjaga integritas ledger stok.']);
        }

        $prescription->items()->delete();
        $prescription->delete();

        return redirect()->route('staff.pharmacy.index')->with('success', "Riwayat resep {$number} berhasil dihapus.");
    }
}
