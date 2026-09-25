<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MedicineController extends Controller
{
    public function index(Request $request): View
    {
        $query = Medicine::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('sku', 'LIKE', "%{$search}%")
                  ->orWhere('category', 'LIKE', "%{$search}%");
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        }

        $medicines = $query->orderBy('name')->paginate(15)->withQueryString();

        $stats = [
            'total' => Medicine::count(),
            'active' => Medicine::where('is_active', true)->count(),
            'low_stock' => Medicine::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'out_of_stock' => Medicine::where('stock', '<=', 0)->count(),
        ];

        return view('admin.medicines.index', compact('medicines', 'stats'));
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
            'adjustment_type' => ['required', 'in:IN,OUT,ADJUSTMENT'],
            'quantity' => ['required', 'integer', 'min:1'],
            'notes' => ['required', 'string', 'max:255'],
        ]);

        $qty = $validated['quantity'];
        $oldStock = $medicine->stock;

        $type = match ($validated['adjustment_type']) {
            'IN' => MedicineStockMovement::TYPE_RECEIVE,
            'OUT' => MedicineStockMovement::TYPE_DAMAGE,
            'ADJUSTMENT' => MedicineStockMovement::TYPE_ADJUSTMENT,
        };

        if ($validated['adjustment_type'] === 'OUT' && $oldStock < $qty) {
            return back()->with('error', 'Jumlah pengurangan melebihi stok yang tersedia saat ini.');
        }

        $newStock = match ($validated['adjustment_type']) {
            'IN' => $oldStock + $qty,
            'OUT' => $oldStock - $qty,
            'ADJUSTMENT' => $qty,
        };

        $delta = match ($validated['adjustment_type']) {
            'IN' => $qty,
            'OUT' => -$qty,
            'ADJUSTMENT' => $qty - $oldStock,
        };

        DB::transaction(function () use ($medicine, $type, $delta, $oldStock, $newStock, $validated) {
            $medicine->update(['stock' => $newStock]);

            MedicineStockMovement::create([
                'medicine_id' => $medicine->id,
                'type' => $type,
                'before_stock' => $oldStock,
                'quantity' => $delta,
                'after_stock' => $newStock,
                'reference_number' => 'ADJ-' . time(),
                'notes' => $validated['notes'],
                'created_by' => Auth::id() ?? 1,
            ]);

            AuditLog::record('MEDICINE_STOCK_ADJUSTED', $medicine, null, [
                'name' => $medicine->name,
                'new_stock' => $newStock,
                'notes' => $validated['notes'],
            ], Auth::id());
        });

        return back()->with('success', "Stok obat {$medicine->name} berhasil disesuaikan menjadi {$newStock} {$medicine->unit}.");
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
