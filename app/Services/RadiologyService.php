<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\RadiologyOrder;
use App\Models\RadiologyResult;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RadiologyService
{
    /**
     * Standard exam price catalog for radiology services
     */
    public const EXAM_PRICES = [
        'Rontgen Thorax PA / AP' => 150000,
        'Rontgen Ekstremitas (Tulang/Sendi)' => 175000,
        'Rontgen Abdomen 3 Posisi' => 220000,
        'CT-Scan Kepala Non-Kontras' => 950000,
        'CT-Scan Abdomen dengan Kontras' => 1450000,
        'USG Abdomen Upper / Lower' => 280000,
        'USG Doppler Vaskular' => 450000,
        'MRI Brain / Lumbal' => 2100000,
    ];

    public function createOrder(array $data, ?Doctor $doctor, User $actor): RadiologyOrder
    {
        return DB::transaction(function () use ($data, $doctor, $actor) {
            $patientId = (int) $data['patient_id'];
            $examType = trim($data['exam_type']);
            $priority = $data['priority'] ?? 'ROUTINE';
            $doctorId = $doctor ? $doctor->id : ($data['doctor_id'] ?? null);

            if (! $doctorId) {
                $firstDoc = Doctor::first();
                $doctorId = $firstDoc ? $firstDoc->id : 1;
            }

            $orderNumber = RadiologyOrder::generateOrderNumber();
            $price = self::EXAM_PRICES[$examType] ?? 200000;

            $order = RadiologyOrder::create([
                'order_number' => $orderNumber,
                'patient_id' => $patientId,
                'doctor_id' => $doctorId,
                'medical_record_id' => $data['medical_record_id'] ?? null,
                'exam_type' => $examType,
                'priority' => $priority,
                'clinical_indication' => $data['clinical_indication'] ?? 'Pemeriksaan Radiologi Diagnostik',
                'status' => RadiologyOrder::STATUS_ORDERED,
            ]);

            // Create/update active open invoice
            $today = date('Y-m-d');
            $invoice = Invoice::where('patient_id', $patientId)
                ->where('status', Invoice::STATUS_ISSUED)
                ->latest()
                ->lockForUpdate()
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
                    'notes' => 'Pemeriksaan Radiologi & Diagnostik Imaging',
                ]);
            }

            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'item_type' => InvoiceItem::TYPE_RADIOLOGY,
                'item_name' => "Radiologi: {$examType} [{$orderNumber}]",
                'quantity' => 1,
                'unit_price' => $price,
                'total_price' => $price,
            ]);

            $newTotal = $invoice->items()->sum('total_price');
            $invoice->update([
                'subtotal' => $newTotal,
                'total_amount' => $newTotal,
            ]);

            AuditLog::record('RADIOLOGY_ORDER_CREATED', $order, null, [
                'order_number' => $orderNumber,
                'exam_type' => $examType,
                'priority' => $priority,
                'fee' => $price,
            ], $actor->id);

            return $order;
        });
    }

    public function schedule(RadiologyOrder $order, string $dateTime, User $actor): RadiologyOrder
    {
        return DB::transaction(function () use ($order, $dateTime, $actor) {
            $lockedOrder = RadiologyOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedOrder->status;
            $lockedOrder->update([
                'status' => RadiologyOrder::STATUS_SCHEDULED,
                'scheduled_at' => Carbon::parse($dateTime),
            ]);

            AuditLog::record('RADIOLOGY_ORDER_SCHEDULED', $lockedOrder, ['status' => $oldStatus], [
                'status' => RadiologyOrder::STATUS_SCHEDULED,
                'scheduled_at' => $dateTime,
            ], $actor->id);

            return $lockedOrder;
        });
    }

    public function checkIn(RadiologyOrder $order, User $actor): RadiologyOrder
    {
        return DB::transaction(function () use ($order, $actor) {
            $lockedOrder = RadiologyOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedOrder->status;
            $lockedOrder->update([
                'status' => RadiologyOrder::STATUS_CHECKED_IN,
                'checked_in_at' => now(),
            ]);

            AuditLog::record('RADIOLOGY_ORDER_CHECKED_IN', $lockedOrder, ['status' => $oldStatus], [
                'status' => RadiologyOrder::STATUS_CHECKED_IN,
                'checked_in_at' => now()->toDateTimeString(),
            ], $actor->id);

            return $lockedOrder;
        });
    }

    public function startExamination(RadiologyOrder $order, User $actor): RadiologyOrder
    {
        return DB::transaction(function () use ($order, $actor) {
            $lockedOrder = RadiologyOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedOrder->status;
            $lockedOrder->update([
                'status' => RadiologyOrder::STATUS_IN_PROGRESS,
                'in_progress_at' => now(),
            ]);

            AuditLog::record('RADIOLOGY_EXAM_STARTED', $lockedOrder, ['status' => $oldStatus], [
                'status' => RadiologyOrder::STATUS_IN_PROGRESS,
                'in_progress_at' => now()->toDateTimeString(),
            ], $actor->id);

            return $lockedOrder;
        });
    }

    public function submitResult(
        RadiologyOrder $order,
        array $data,
        ?UploadedFile $file,
        User $actor,
        bool $autoVerify = true
    ): RadiologyResult {
        return DB::transaction(function () use ($order, $data, $file, $actor, $autoVerify) {
            $lockedOrder = RadiologyOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $attachmentPath = null;
            if ($file) {
                $filename = 'rad_' . $lockedOrder->order_number . '_' . time() . '.' . $file->getClientOriginalExtension();
                $attachmentPath = $file->storeAs('radiology_results', $filename, 'local');
            }

            $radiologistName = !empty($data['radiologist_name'])
                ? $data['radiologist_name']
                : ($actor->doctor?->full_name ?? $actor->name);

            $result = RadiologyResult::updateOrCreate(
                ['radiology_order_id' => $lockedOrder->id],
                [
                    'findings' => $data['findings'],
                    'impression' => $data['impression'],
                    'radiologist_name' => $radiologistName,
                    'file_path' => $attachmentPath ?? $lockedOrder->result?->file_path,
                    'is_verified' => $autoVerify,
                    'verified_by' => $autoVerify ? $actor->id : null,
                    'verified_at' => $autoVerify ? now() : null,
                ]
            );

            $newStatus = $autoVerify ? RadiologyOrder::STATUS_COMPLETED : RadiologyOrder::STATUS_RESULT_PENDING;
            $lockedOrder->update([
                'status' => $newStatus,
                'completed_at' => $autoVerify ? now() : null,
            ]);

            AuditLog::record('RADIOLOGY_RESULT_SUBMITTED', $result, null, [
                'order_number' => $lockedOrder->order_number,
                'radiologist_name' => $radiologistName,
                'verified' => $autoVerify,
            ], $actor->id);

            return $result;
        });
    }

    public function verifyResult(RadiologyResult $result, User $actor): RadiologyResult
    {
        return DB::transaction(function () use ($result, $actor) {
            $lockedResult = RadiologyResult::where('id', $result->id)->lockForUpdate()->firstOrFail();
            $lockedOrder = RadiologyOrder::where('id', $lockedResult->radiology_order_id)->lockForUpdate()->firstOrFail();

            $lockedResult->update([
                'is_verified' => true,
                'verified_by' => $actor->id,
                'verified_at' => now(),
            ]);

            $lockedOrder->update([
                'status' => RadiologyOrder::STATUS_COMPLETED,
                'completed_at' => now(),
            ]);

            AuditLog::record('RADIOLOGY_RESULT_VERIFIED', $lockedResult, null, [
                'order_number' => $lockedOrder->order_number,
                'verified_by' => $actor->name,
            ], $actor->id);

            return $lockedResult;
        });
    }

    public function amendResult(
        RadiologyResult $result,
        array $data,
        string $reason,
        ?UploadedFile $file,
        User $actor
    ): RadiologyResult {
        return DB::transaction(function () use ($result, $data, $reason, $file, $actor) {
            $lockedResult = RadiologyResult::where('id', $result->id)->lockForUpdate()->firstOrFail();
            $originalFindings = $lockedResult->original_findings ?: $lockedResult->findings;
            $originalImpression = $lockedResult->original_impression ?: $lockedResult->impression;

            $attachmentPath = $lockedResult->file_path;
            if ($file) {
                $filename = 'rad_amend_' . $lockedResult->order->order_number . '_' . time() . '.' . $file->getClientOriginalExtension();
                $attachmentPath = $file->storeAs('radiology_results', $filename, 'local');
            }

            $lockedResult->update([
                'findings' => $data['findings'],
                'impression' => $data['impression'],
                'file_path' => $attachmentPath,
                'is_amended' => true,
                'amendment_reason' => $reason,
                'original_findings' => $originalFindings,
                'original_impression' => $originalImpression,
                'verified_by' => $actor->id,
                'verified_at' => now(),
            ]);

            AuditLog::record('RADIOLOGY_RESULT_AMENDED', $lockedResult, [
                'previous_findings' => $originalFindings,
                'previous_impression' => $originalImpression,
            ], [
                'amendment_reason' => $reason,
                'new_findings' => $data['findings'],
                'new_impression' => $data['impression'],
            ], $actor->id);

            return $lockedResult;
        });
    }

    public function cancelOrder(RadiologyOrder $order, string $reason, User $actor): RadiologyOrder
    {
        return DB::transaction(function () use ($order, $reason, $actor) {
            $lockedOrder = RadiologyOrder::where('id', $order->id)->lockForUpdate()->firstOrFail();
            $oldStatus = $lockedOrder->status;
            $lockedOrder->update([
                'status' => RadiologyOrder::STATUS_CANCELLED,
            ]);

            // Adjust invoice if open
            $invoiceItem = InvoiceItem::where('item_name', 'LIKE', "%[{$lockedOrder->order_number}]%")->first();
            if ($invoiceItem && $invoiceItem->invoice->status === Invoice::STATUS_ISSUED) {
                $invoice = $invoiceItem->invoice;
                $invoiceItem->delete();
                $newTotal = $invoice->items()->sum('total_price');
                $invoice->update([
                    'subtotal' => $newTotal,
                    'total_amount' => $newTotal,
                ]);
            }

            AuditLog::record('RADIOLOGY_ORDER_CANCELLED', $lockedOrder, ['status' => $oldStatus], [
                'status' => RadiologyOrder::STATUS_CANCELLED,
                'cancel_reason' => $reason,
            ], $actor->id);

            return $lockedOrder;
        });
    }
}
