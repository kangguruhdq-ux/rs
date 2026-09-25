<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\LabOrder;
use App\Models\LabOrderItem;
use App\Models\LabResult;
use App\Models\LabResultItem;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class LaboratoryService
{
    public function createOrder(array $data, Doctor $doctor, User $actor): LabOrder
    {
        return DB::transaction(function () use ($data, $doctor, $actor) {
            $patientId = (int) $data['patient_id'];
            $items = $data['items'] ?? [];

            if (empty($items)) {
                throw new RuntimeException('Order laboratorium harus memiliki minimal 1 jenis tes.');
            }

            $orderNumber = LabOrder::generateOrderNumber();

            $order = LabOrder::create([
                'order_number' => $orderNumber,
                'patient_id' => $patientId,
                'doctor_id' => $doctor->id,
                'medical_record_id' => $data['medical_record_id'] ?? null,
                'clinical_notes' => $data['clinical_notes'] ?? null,
                'status' => LabOrder::STATUS_ORDERED,
            ]);

            $totalPrice = 0;
            foreach ($items as $item) {
                $price = (float) ($item['price'] ?? 75000);
                LabOrderItem::create([
                    'lab_order_id' => $order->id,
                    'test_name' => $item['test_name'],
                    'price' => $price,
                ]);
                $totalPrice += $price;
            }

            // Create/update invoice item
            $today = date('Y-m-d');
            $invoice = Invoice::where('patient_id', $patientId)
                ->where('status', Invoice::STATUS_ISSUED)
                ->latest()
                ->first();

            if (! $invoice) {
                $invNumber = Invoice::generateInvoiceNumber($today);
                $invoice = Invoice::create([
                    'invoice_number' => $invNumber,
                    'patient_id' => $patientId,
                    'issue_date' => $today,
                    'due_date' => Carbon::parse($today)->addDays(1)->format('Y-m-d'),
                    'subtotal' => 0,
                    'discount' => 0,
                    'tax' => 0,
                    'total_amount' => 0,
                    'paid_amount' => 0,
                    'status' => Invoice::STATUS_ISSUED,
                    'notes' => 'Pemeriksaan Laboratorium Patologi',
                ]);
            }

            foreach ($items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => InvoiceItem::TYPE_LAB,
                    'item_name' => "Pemeriksaan Lab: {$item['test_name']}",
                    'quantity' => 1,
                    'unit_price' => (float) ($item['price'] ?? 75000),
                    'total_price' => (float) ($item['price'] ?? 75000),
                ]);
            }

            $newTotal = $invoice->items()->sum('total_price');
            $invoice->update([
                'subtotal' => $newTotal,
                'total_amount' => $newTotal,
            ]);

            AuditLog::record('LAB_ORDER_CREATED', $order, null, [
                'order_number' => $orderNumber,
                'tests_count' => count($items),
            ], $actor->id);

            return $order;
        });
    }

    public function collectSample(LabOrder $order, User $actor): LabOrder
    {
        return DB::transaction(function () use ($order, $actor) {
            $locked = LabOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            $oldStatus = $locked->status;
            $locked->update([
                'status' => LabOrder::STATUS_SAMPLE_COLLECTED,
                'sample_collected_at' => now(),
            ]);

            AuditLog::record('LAB_SAMPLE_COLLECTED', $locked, ['status' => $oldStatus], ['status' => LabOrder::STATUS_SAMPLE_COLLECTED], $actor->id);

            return $locked;
        });
    }

    public function submitResult(LabOrder $order, array $resultData, User $actor): LabResult
    {
        return DB::transaction(function () use ($order, $resultData, $actor) {
            $lockedOrder = LabOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();

            $resCode = LabResult::generateResultCode();

            $result = LabResult::updateOrCreate(
                ['lab_order_id' => $lockedOrder->id],
                [
                    'result_code' => $resCode,
                    'conclusion' => $resultData['conclusion'] ?? null,
                    'attachment_path' => $resultData['attachment_path'] ?? null,
                    'is_verified' => false,
                ]
            );

            // Re-create result items
            $result->items()->delete();
            foreach ($resultData['items'] ?? [] as $item) {
                LabResultItem::create([
                    'lab_result_id' => $result->id,
                    'parameter' => $item['parameter'],
                    'result_value' => $item['result_value'],
                    'unit' => $item['unit'] ?? null,
                    'reference_range' => $item['reference_range'] ?? null,
                    'abnormal_flag' => $item['abnormal_flag'] ?? 'NORMAL',
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            $lockedOrder->update(['status' => LabOrder::STATUS_RESULT_READY]);

            AuditLog::record('LAB_RESULT_SUBMITTED', $result, null, ['result_code' => $resCode], $actor->id);

            return $result;
        });
    }

    public function verifyResult(LabResult $result, User $actor): LabResult
    {
        return DB::transaction(function () use ($result, $actor) {
            $locked = LabResult::where('id', $result->id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'is_verified' => true,
                'verified_by' => $actor->id,
                'verified_at' => now(),
            ]);

            if ($locked->labOrder) {
                $locked->labOrder->update([
                    'status' => LabOrder::STATUS_VERIFIED,
                    'verified_by' => $actor->id,
                    'verified_at' => now(),
                ]);
            }

            AuditLog::record('LAB_RESULT_VERIFIED', $locked, ['is_verified' => false], ['is_verified' => true], $actor->id);

            return $locked;
        });
    }
}
