<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Medicine;
use App\Models\MedicineStockMovement;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\PrescriptionItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PharmacyService
{
    /**
     * Create prescription from consultation
     */
    public function createPrescription(array $data, Doctor $doctor, User $actor): Prescription
    {
        return DB::transaction(function () use ($data, $doctor, $actor) {
            $patientId = (int) $data['patient_id'];
            $medicalRecordId = $data['medical_record_id'] ?? null;
            $items = $data['items'] ?? [];

            if (empty($items)) {
                throw new RuntimeException('Resep harus memiliki minimal 1 item obat.');
            }

            $rxNumber = Prescription::generatePrescriptionNumber();

            $prescription = Prescription::create([
                'prescription_number' => $rxNumber,
                'medical_record_id' => $medicalRecordId,
                'patient_id' => $patientId,
                'doctor_id' => $doctor->id,
                'status' => Prescription::STATUS_PENDING,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                $med = Medicine::findOrFail($item['medicine_id']);
                $qty = (int) $item['quantity'];
                $unitPrice = (float) $med->price;
                $totalPrice = $unitPrice * $qty;

                PrescriptionItem::create([
                    'prescription_id' => $prescription->id,
                    'medicine_id' => $med->id,
                    'dosage' => $item['dosage'],
                    'frequency' => $item['frequency'],
                    'duration' => $item['duration'],
                    'instruction' => $item['instruction'] ?? null,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total_price' => $totalPrice,
                ]);
            }

            AuditLog::record('PRESCRIPTION_CREATED', $prescription, null, [
                'prescription_number' => $rxNumber,
                'items_count' => count($items),
            ], $actor->id);

            return $prescription;
        });
    }

    /**
     * Dispense prescription with strict stock ledger locking & anti-negative-stock validation
     */
    public function dispensePrescription(Prescription $prescription, User $actor): Prescription
    {
        return DB::transaction(function () use ($prescription, $actor) {
            $lockedRx = Prescription::where('id', $prescription->id)->lockForUpdate()->firstOrFail();

            if ($lockedRx->status === Prescription::STATUS_DISPENSED) {
                return $lockedRx;
            }

            if ($lockedRx->status === Prescription::STATUS_CANCELLED) {
                throw new RuntimeException('Resep ini telah dibatalkan dan tidak dapat diproses.');
            }

            $totalMedicineCost = 0;

            // Iterate items and lock medicines
            foreach ($lockedRx->items as $item) {
                $medicine = Medicine::where('id', $item->medicine_id)->lockForUpdate()->firstOrFail();

                if ($medicine->stock < $item->quantity) {
                    throw new RuntimeException("Stok obat {$medicine->name} tidak mencukupi (Tersedia: {$medicine->stock}, Diminta: {$item->quantity}).");
                }

                $beforeStock = $medicine->stock;
                $afterStock = $beforeStock - $item->quantity;

                // Deduct stock
                $medicine->update(['stock' => $afterStock]);

                // Record stock movement in ledger
                MedicineStockMovement::create([
                    'medicine_id' => $medicine->id,
                    'type' => MedicineStockMovement::TYPE_DISPENSE,
                    'before_stock' => $beforeStock,
                    'quantity' => -$item->quantity,
                    'after_stock' => $afterStock,
                    'reference_number' => $lockedRx->prescription_number,
                    'notes' => "Penyerahan resep {$lockedRx->prescription_number} kepada pasien",
                    'created_by' => $actor->id,
                ]);

                $totalMedicineCost += (float) $item->total_price;
            }

            $lockedRx->update([
                'status' => Prescription::STATUS_DISPENSED,
                'dispensed_by' => $actor->id,
                'dispensed_at' => now(),
            ]);

            // Add medicine bill to patient's invoice
            $today = date('Y-m-d');
            $existingInvoice = Invoice::where('patient_id', $lockedRx->patient_id)
                ->where('status', Invoice::STATUS_ISSUED)
                ->latest()
                ->first();

            if (! $existingInvoice) {
                $invNumber = Invoice::generateInvoiceNumber($today);
                $existingInvoice = Invoice::create([
                    'invoice_number' => $invNumber,
                    'patient_id' => $lockedRx->patient_id,
                    'issue_date' => $today,
                    'due_date' => Carbon::parse($today)->addDays(1)->format('Y-m-d'),
                    'subtotal' => 0,
                    'discount' => 0,
                    'tax' => 0,
                    'total_amount' => 0,
                    'paid_amount' => 0,
                    'status' => Invoice::STATUS_ISSUED,
                    'notes' => 'Tagihan Obat & Pelayanan Farmasi',
                ]);
            }

            foreach ($lockedRx->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $existingInvoice->id,
                    'item_type' => InvoiceItem::TYPE_MEDICINE,
                    'item_name' => "Obat: {$item->medicine->name} ({$item->quantity} {$item->medicine->unit})",
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'total_price' => $item->total_price,
                ]);
            }

            $newTotal = $existingInvoice->items()->sum('total_price');
            $existingInvoice->update([
                'subtotal' => $newTotal,
                'total_amount' => $newTotal,
            ]);

            AuditLog::record('PRESCRIPTION_DISPENSED', $lockedRx, null, [
                'prescription_number' => $lockedRx->prescription_number,
                'total_cost' => $totalMedicineCost,
            ], $actor->id);

            return $lockedRx;
        });
    }

    /**
     * Adjust medicine stock manually with ledger entry
     */
    public function adjustStock(Medicine $medicine, string $type, int $quantity, ?string $reference, ?string $notes, User $actor): Medicine
    {
        return DB::transaction(function () use ($medicine, $type, $quantity, $reference, $notes, $actor) {
            $locked = Medicine::where('id', $medicine->id)->lockForUpdate()->firstOrFail();

            $beforeStock = $locked->stock;
            $delta = match ($type) {
                MedicineStockMovement::TYPE_RECEIVE, MedicineStockMovement::TYPE_RETURN => abs($quantity),
                MedicineStockMovement::TYPE_DISPENSE, MedicineStockMovement::TYPE_DAMAGE, MedicineStockMovement::TYPE_EXPIRED => -abs($quantity),
                MedicineStockMovement::TYPE_ADJUSTMENT => $quantity, // can be positive or negative
                default => 0,
            };

            $afterStock = $beforeStock + $delta;
            if ($afterStock < 0) {
                throw new RuntimeException("Penyesuaian stok akan menyebabkan stok bernilai negatif ({$afterStock}). Tindakan dibatalkan.");
            }

            $locked->update(['stock' => $afterStock]);

            MedicineStockMovement::create([
                'medicine_id' => $locked->id,
                'type' => $type,
                'before_stock' => $beforeStock,
                'quantity' => $delta,
                'after_stock' => $afterStock,
                'reference_number' => $reference,
                'notes' => $notes,
                'created_by' => $actor->id,
            ]);

            AuditLog::record('MEDICINE_STOCK_ADJUSTED', $locked, ['stock' => $beforeStock], [
                'stock' => $afterStock,
                'type' => $type,
                'delta' => $delta,
            ], $actor->id);

            return $locked;
        });
    }
}
