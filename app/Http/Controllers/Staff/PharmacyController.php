<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Prescription;
use App\Services\PharmacyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PharmacyController extends Controller
{
    public function __construct(protected PharmacyService $pharmacyService) {}

    public function index(Request $request): View
    {
        $status = $request->input('status', 'PENDING');

        $query = Prescription::with(['patient', 'doctor.clinic', 'items.medicine']);

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('prescription_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', function ($pq) use ($search) {
                      $pq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('patient_number', 'LIKE', "%{$search}%");
                  })
                  ->orWhereHas('doctor', function ($dq) use ($search) {
                      $dq->where('full_name', 'LIKE', "%{$search}%");
                  });
            });
        }

        $prescriptions = $query->latest()->paginate(12)->withQueryString();

        $counts = [
            'all' => Prescription::count(),
            'pending' => Prescription::where('status', Prescription::STATUS_PENDING)->count(),
            'processing' => Prescription::where('status', Prescription::STATUS_PROCESSING)->count(),
            'ready' => Prescription::where('status', Prescription::STATUS_READY)->count(),
            'dispensed' => Prescription::where('status', Prescription::STATUS_DISPENSED)->count(),
            'cancelled' => Prescription::where('status', Prescription::STATUS_CANCELLED)->count(),
        ];

        $patients = \App\Models\Patient::orderBy('full_name')->get(['id', 'patient_number', 'full_name', 'nik', 'date_of_birth']);
        $doctors = \App\Models\Doctor::with('clinic')->where('status', 'ACTIVE')->orderBy('full_name')->get();
        $medicines = Medicine::where('is_active', true)->orderBy('name')->get();

        return view('staff.pharmacy.index', compact('prescriptions', 'status', 'counts', 'patients', 'doctors', 'medicines'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'exists:patients,id'],
            'doctor_id' => ['required', 'exists:doctors,id'],
            'status' => ['nullable', 'in:PENDING,PROCESSING,READY,DISPENSED'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.medicine_id' => ['required', 'exists:medicines,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.dosage' => ['nullable', 'string', 'max:100'],
            'items.*.frequency' => ['nullable', 'string', 'max:100'],
            'items.*.duration' => ['nullable', 'string', 'max:50'],
            'items.*.instruction' => ['nullable', 'string', 'max:255'],
        ]);

        $prescription = DB::transaction(function () use ($validated, $request) {
            $prescription = Prescription::create([
                'prescription_number' => Prescription::generatePrescriptionNumber(),
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $validated['doctor_id'],
                'status' => $validated['status'] ?? Prescription::STATUS_PENDING,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['items'] as $itemData) {
                $medicine = Medicine::findOrFail($itemData['medicine_id']);
                $unitPrice = $medicine->price;
                $totalPrice = $unitPrice * $itemData['quantity'];

                $prescription->items()->create([
                    'medicine_id' => $medicine->id,
                    'dosage' => $itemData['dosage'] ?? 'Sesuai Resep',
                    'frequency' => $itemData['frequency'] ?? '3x1 Sehari',
                    'duration' => $itemData['duration'] ?? '3 Hari',
                    'instruction' => $itemData['instruction'] ?? null,
                    'quantity' => $itemData['quantity'],
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            AuditLog::record('PRESCRIPTION_CREATED', $prescription, null, [
                'prescription_number' => $prescription->prescription_number,
                'patient_id' => $prescription->patient_id,
                'items_count' => count($validated['items']),
            ], Auth::id());

            if (($validated['status'] ?? '') === Prescription::STATUS_DISPENSED) {
                $this->pharmacyService->dispensePrescription($prescription, Auth::user());
            }

            return $prescription;
        });

        $redirectRoute = request()->routeIs('admin.*') ? 'admin.pharmacy.index' : 'staff.pharmacy.index';
        return redirect()->route($redirectRoute)->with('success', "Resep {$prescription->prescription_number} berhasil diterbitkan.");
    }

    public function update(Request $request, Prescription $prescription): RedirectResponse
    {
        $validated = $request->validate([
            'doctor_id' => ['nullable', 'exists:doctors,id'],
            'status' => ['required', 'in:PENDING,PROCESSING,READY,DISPENSED,CANCELLED'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $oldStatus = $prescription->status;
        $newStatus = $validated['status'];

        DB::transaction(function () use ($prescription, $validated, $oldStatus, $newStatus) {
            if ($oldStatus !== Prescription::STATUS_DISPENSED && $newStatus === Prescription::STATUS_DISPENSED) {
                $prescription->update([
                    'doctor_id' => $validated['doctor_id'] ?? $prescription->doctor_id,
                    'notes' => $validated['notes'] ?? $prescription->notes,
                ]);
                $this->pharmacyService->dispensePrescription($prescription, Auth::user());
            } else {
                $prescription->update([
                    'doctor_id' => $validated['doctor_id'] ?? $prescription->doctor_id,
                    'status' => $newStatus,
                    'notes' => $validated['notes'] ?? $prescription->notes,
                ]);
            }

            AuditLog::record('PRESCRIPTION_UPDATED', $prescription, ['status' => $oldStatus], [
                'status' => $newStatus,
                'notes' => $validated['notes'] ?? null,
            ], Auth::id());
        });

        $redirectRoute = request()->routeIs('admin.*') ? 'admin.pharmacy.index' : 'staff.pharmacy.index';
        return redirect()->route($redirectRoute)->with('success', "Data resep {$prescription->prescription_number} berhasil diperbarui.");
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
        $tab = $request->input('tab', 'catalog');

        // Medicines Catalog Query
        $query = Medicine::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%");
            });
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        }

        $medicines = $query->orderBy('name')->paginate(15, ['*'], 'medicines_page')->withQueryString();

        $stats = [
            'total' => Medicine::count(),
            'active' => Medicine::where('is_active', true)->count(),
            'low_stock' => Medicine::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'out_of_stock' => Medicine::where('stock', '<=', 0)->count(),
        ];

        // Stock Ledger Movements Query
        $movQuery = MedicineStockMovement::with(['medicine', 'createdBy'])->latest();

        if ($medId = $request->input('medicine_id')) {
            $movQuery->where('medicine_id', $medId);
        }

        if ($type = $request->input('type')) {
            $movQuery->where('type', $type);
        }

        if ($movSearch = $request->input('ledger_search')) {
            $movQuery->where(function ($q) use ($movSearch) {
                $q->where('reference_number', 'LIKE', "%{$movSearch}%")
                  ->orWhere('notes', 'LIKE', "%{$movSearch}%")
                  ->orWhereHas('medicine', function ($mq) use ($movSearch) {
                      $mq->where('name', 'LIKE', "%{$movSearch}%")
                         ->orWhere('sku', 'LIKE', "%{$movSearch}%");
                  });
            });
        }

        if ($startDate = $request->input('start_date')) {
            $movQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate = $request->input('end_date')) {
            $movQuery->whereDate('created_at', '<=', $endDate);
        }

        $movements = $movQuery->paginate(20, ['*'], 'ledger_page')->withQueryString();

        $ledgerStats = [
            'total' => MedicineStockMovement::count(),
            'receive' => MedicineStockMovement::where('type', MedicineStockMovement::TYPE_RECEIVE)->count(),
            'dispense' => MedicineStockMovement::where('type', MedicineStockMovement::TYPE_DISPENSE)->count(),
            'adjustment' => MedicineStockMovement::where('type', MedicineStockMovement::TYPE_ADJUSTMENT)->count(),
            'damage_expired' => MedicineStockMovement::whereIn('type', [MedicineStockMovement::TYPE_DAMAGE, MedicineStockMovement::TYPE_EXPIRED])->count(),
        ];

        $allMedicines = Medicine::orderBy('name')->get(['id', 'sku', 'name', 'unit', 'stock', 'minimum_stock']);

        return view('staff.pharmacy.inventory', compact(
            'medicines',
            'stats',
            'movements',
            'ledgerStats',
            'allMedicines',
            'tab'
        ));
    }

    public function ledger(Request $request): RedirectResponse
    {
        return redirect()->route('staff.pharmacy.inventory', array_merge($request->query(), ['tab' => 'ledger']));
    }

    public function stockCard(Medicine $medicine): JsonResponse
    {
        $movements = $medicine->stockMovements()
            ->with('createdBy:id,name')
            ->latest()
            ->take(50)
            ->get();

        return response()->json([
            'medicine' => $medicine,
            'movements' => $movements,
        ]);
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
            'sku' => ['required', 'string', 'max:50', 'unique:medicines,sku'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'batch_number' => ['nullable', 'string', 'max:50'],
            'expiry_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $medicine = Medicine::create([
                'sku' => strtoupper($validated['sku']),
                'name' => $validated['name'],
                'category' => $validated['category'],
                'unit' => $validated['unit'],
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'minimum_stock' => $validated['minimum_stock'],
                'batch_number' => $validated['batch_number'] ?? null,
                'expiry_date' => $validated['expiry_date'] ?? null,
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            if ($medicine->stock > 0) {
                MedicineStockMovement::create([
                    'medicine_id' => $medicine->id,
                    'type' => MedicineStockMovement::TYPE_RECEIVE,
                    'before_stock' => 0,
                    'quantity' => $medicine->stock,
                    'after_stock' => $medicine->stock,
                    'reference_number' => 'INIT-' . $medicine->sku,
                    'notes' => 'Stok awal pendaftaran obat baru oleh Staf Farmasi',
                    'created_by' => Auth::id() ?? 1,
                ]);
            }

            AuditLog::record('MEDICINE_CREATED', $medicine, null, ['name' => $medicine->name, 'sku' => $medicine->sku], Auth::id());
        });

        return back()->with('success', "Obat {$validated['name']} berhasil ditambahkan ke inventaris farmasi.");
    }

    public function updateMedicine(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', Rule::unique('medicines', 'sku')->ignore($medicine->id)],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:30'],
            'price' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
            'batch_number' => ['nullable', 'string', 'max:50'],
            'expiry_date' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $medicine->update([
            'sku' => strtoupper($validated['sku']),
            'name' => $validated['name'],
            'category' => $validated['category'],
            'unit' => $validated['unit'],
            'price' => $validated['price'],
            'minimum_stock' => $validated['minimum_stock'],
            'batch_number' => $validated['batch_number'] ?? null,
            'expiry_date' => $validated['expiry_date'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record('MEDICINE_UPDATED', $medicine, null, ['name' => $medicine->name], Auth::id());

        return back()->with('success', "Data obat {$medicine->name} berhasil diperbarui.");
    }

    public function destroyMedicine(Medicine $medicine): RedirectResponse
    {
        $name = $medicine->name;

        if ($medicine->prescriptionItems()->exists()) {
            $medicine->update(['is_active' => false]);
            AuditLog::record('MEDICINE_DEACTIVATED', $medicine, null, ['name' => $name], Auth::id());
            return back()->with('success', "Obat {$name} memiliki riwayat transaksi resep klinis, status diubah menjadi Non-Aktif (arsip aman).");
        }

        $medicine->stockMovements()->delete();
        $medicine->delete();

        AuditLog::record('MEDICINE_DELETED', null, null, ['name' => $name], Auth::id());

        return back()->with('success', "Obat {$name} berhasil dihapus dari sistem inventaris.");
    }

    public function destroyMovement(MedicineStockMovement $movement): RedirectResponse
    {
        if ($movement->type === MedicineStockMovement::TYPE_DISPENSE) {
            return back()->withErrors(['movement' => 'Mutasi penyerahan resep dokter tidak dapat dihapus langsung dari ledger. Lakukan pembatalan resep via alur klinis.']);
        }

        $medicine = $movement->medicine;
        $reversalQty = -$movement->quantity;
        $newStock = $medicine->stock + $reversalQty;

        if ($newStock < 0) {
            return back()->withErrors(['movement' => "Pembatalan mutasi ini akan membuat stok obat bernilai negatif ({$newStock}). Tindakan dibatalkan."]);
        }

        DB::transaction(function () use ($movement, $medicine, $newStock) {
            $oldStock = $medicine->stock;
            $medicine->update(['stock' => $newStock]);

            AuditLog::record('MEDICINE_STOCK_REVERTED', $medicine, [
                'stock' => $oldStock,
                'movement_id' => $movement->id,
            ], [
                'stock' => $newStock,
                'reason' => 'Koreksi/Penghapusan mutasi salah catat oleh Farmasi',
            ], Auth::id());

            $movement->delete();
        });

        return back()->with('success', "Catatan mutasi #{$movement->id} berhasil dihapus dan stok obat {$medicine->name} telah dikembalikan secara akurat.");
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
