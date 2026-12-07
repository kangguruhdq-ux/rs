<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Services\PharmacyService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function __construct(protected PharmacyService $pharmacyService) {}

    public function index(Request $request): View
    {
        $tab = $request->input('tab', 'catalog');

        // Catalog Query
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

        // Stock Movements (Ledger) Query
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

        return view('admin.medicines.index', compact(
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
        return redirect()->route('admin.medicines.index', array_merge($request->query(), ['tab' => 'ledger']));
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

    public function create(): View
    {
        return view('admin.medicines.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', 'unique:medicines,sku'],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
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
                    'notes' => 'Stok awal pendaftaran obat baru oleh Admin',
                    'created_by' => Auth::id() ?? 1,
                ]);
            }

            AuditLog::record('MEDICINE_CREATED', $medicine, null, ['name' => $medicine->name, 'sku' => $medicine->sku], Auth::id());
        });

        return redirect()->route('admin.medicines.index')->with('success', "Obat {$validated['name']} berhasil ditambahkan ke inventaris.");
    }

    public function edit(Medicine $medicine): View
    {
        return view('admin.medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:50', Rule::unique('medicines', 'sku')->ignore($medicine->id)],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:50'],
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

        return redirect()->route('admin.medicines.index')->with('success', "Data obat {$medicine->name} berhasil diperbarui.");
    }

    public function adjustStock(Request $request, Medicine $medicine): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['nullable', 'in:RECEIVE,DISPENSE,RETURN,DAMAGE,EXPIRED,ADJUSTMENT'],
            'adjustment_type' => ['nullable', 'in:IN,OUT,ADJUSTMENT'],
            'quantity' => ['required', 'integer'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'notes' => ['required', 'string', 'max:255'],
        ]);

        // Harmonize types between admin and pharmacy
        $type = $validated['type'] ?? match ($validated['adjustment_type'] ?? 'IN') {
            'IN' => MedicineStockMovement::TYPE_RECEIVE,
            'OUT' => MedicineStockMovement::TYPE_DAMAGE,
            'ADJUSTMENT' => MedicineStockMovement::TYPE_ADJUSTMENT,
            default => MedicineStockMovement::TYPE_RECEIVE,
        };

        try {
            $this->pharmacyService->adjustStock(
                $medicine,
                $type,
                $validated['quantity'],
                $validated['reference_number'] ?? ('ADJ-' . time()),
                $validated['notes'],
                Auth::user()
            );

            return back()->with('success', "Stok obat {$medicine->name} berhasil diperbarui.");
        } catch (\Throwable $e) {
            return back()->withErrors(['stock' => $e->getMessage()]);
        }
    }

    public function destroyMovement(MedicineStockMovement $movement): RedirectResponse
    {
        if ($movement->type === MedicineStockMovement::TYPE_DISPENSE) {
            return back()->withErrors(['movement' => 'Mutasi penyerahan resep dokter tidak dapat dihapus manual dari ledger. Pembatalan harus dilakukan via resep pasien.']);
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
                'reason' => 'Koreksi/Penghapusan mutasi salah catat oleh Admin',
            ], Auth::id());

            $movement->delete();
        });

        return back()->with('success', "Catatan mutasi #{$movement->id} berhasil dihapus dan stok obat {$medicine->name} telah dikembalikan secara akurat.");
    }

    public function destroy(Medicine $medicine): RedirectResponse
    {
        $name = $medicine->name;

        if ($medicine->prescriptionItems()->exists()) {
            $medicine->update(['is_active' => false]);
            AuditLog::record('MEDICINE_DEACTIVATED', $medicine, null, ['name' => $name], Auth::id());
            return back()->with('success', "Obat {$name} memiliki riwayat transaksi resep, status diubah menjadi Non-Aktif secara aman.");
        }

        $medicine->stockMovements()->delete();
        $medicine->delete();

        AuditLog::record('MEDICINE_DELETED', null, null, ['name' => $name], Auth::id());

        return redirect()->route('admin.medicines.index')->with('success', "Obat {$name} berhasil dihapus dari sistem.");
    }
}
