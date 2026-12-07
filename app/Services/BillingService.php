<?php

namespace App\Services;

use App\Models\Admission;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BillingService
{
    /**
     * Create invoice with items
     */
    public function createInvoice(Patient $patient, array $items, ?Appointment $appointment = null, ?Admission $admission = null): Invoice
    {
        return DB::transaction(function () use ($patient, $items, $appointment, $admission) {
            $today = date('Y-m-d');
            $invNumber = Invoice::generateInvoiceNumber($today);

            $subtotal = 0;
            foreach ($items as $item) {
                $subtotal += ($item['quantity'] * $item['unit_price']);
            }

            $invoice = Invoice::create([
                'invoice_number' => $invNumber,
                'patient_id' => $patient->id,
                'appointment_id' => $appointment?->id,
                'admission_id' => $admission?->id,
                'issue_date' => $today,
                'due_date' => Carbon::parse($today)->addDays(3)->format('Y-m-d'),
                'subtotal' => $subtotal,
                'discount' => 0,
                'tax' => 0,
                'total_amount' => $subtotal,
                'paid_amount' => 0,
                'status' => Invoice::STATUS_ISSUED,
            ]);

            foreach ($items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => $item['item_type'] ?? InvoiceItem::TYPE_OTHER,
                    'item_name' => $item['item_name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['quantity'] * $item['unit_price'],
                ]);
            }

            return $invoice;
        });
    }

    /**
     * Record payment idempotently with row locking on invoice
     */
    public function recordPayment(
        Invoice $invoice,
        float $amount,
        string $paymentMethod = 'CASH',
        ?string $transactionId = null,
        ?array $payload = null,
        ?User $actor = null
    ): Payment {
        return DB::transaction(function () use ($invoice, $amount, $paymentMethod, $transactionId, $payload, $actor) {
            // Idempotency check: if transaction_id exists and already paid, return it directly
            if ($transactionId) {
                $existingPayment = Payment::where('transaction_id', $transactionId)->first();
                if ($existingPayment && $existingPayment->status === Payment::STATUS_PAID) {
                    return $existingPayment;
                }
            }

            $lockedInvoice = Invoice::where('id', $invoice->id)->lockForUpdate()->firstOrFail();

            if ($lockedInvoice->status === Invoice::STATUS_PAID) {
                throw new RuntimeException("Invoice {$lockedInvoice->invoice_number} sudah lunas.");
            }

            $paymentNumber = Payment::generatePaymentNumber();
            $receiptNumber = Payment::generateReceiptNumber();

            $payment = Payment::create([
                'payment_number' => $paymentNumber,
                'receipt_number' => $receiptNumber,
                'invoice_id' => $lockedInvoice->id,
                'payment_method' => strtoupper($paymentMethod),
                'amount' => $amount,
                'payment_date' => now(),
                'transaction_id' => $transactionId,
                'idempotency_key' => $payload['idempotency_key'] ?? null,
                'status' => Payment::STATUS_PAID,
                'payload' => $payload,
                'notes' => $payload['notes'] ?? null,
                'recorded_by' => $actor?->id,
            ]);

            $newPaidAmount = $lockedInvoice->paid_amount + $amount;
            $newStatus = $newPaidAmount >= $lockedInvoice->total_amount ? Invoice::STATUS_PAID : Invoice::STATUS_PARTIALLY_PAID;

            $lockedInvoice->update([
                'paid_amount' => $newPaidAmount,
                'status' => $newStatus,
            ]);

            AuditLog::record('PAYMENT_RECORDED', $payment, null, [
                'payment_number' => $paymentNumber,
                'invoice_number' => $lockedInvoice->invoice_number,
                'amount' => $amount,
                'status' => $newStatus,
            ], $actor?->id);

            return $payment;
        });
    }

    public function voidPayment(Payment $payment, string $reason, User $actor): void
    {
        DB::transaction(function () use ($payment, $reason, $actor) {
            $lockedInvoice = Invoice::where('id', $payment->invoice_id)->lockForUpdate()->firstOrFail();

            $payment->update([
                'status' => Payment::STATUS_REFUNDED,
                'refund_amount' => $payment->amount,
                'refund_reason' => $reason,
                'refunded_by' => $actor->id,
                'refunded_at' => now(),
                'notes' => trim(($payment->notes ? $payment->notes . ' | ' : '') . "Dibatalkan: {$reason}"),
            ]);

            $validPaidTotal = $lockedInvoice->payments()
                ->where('status', Payment::STATUS_PAID)
                ->sum('amount');

            $newStatus = $validPaidTotal <= 0
                ? Invoice::STATUS_ISSUED
                : ($validPaidTotal >= $lockedInvoice->total_amount ? Invoice::STATUS_PAID : Invoice::STATUS_PARTIALLY_PAID);

            $lockedInvoice->update([
                'paid_amount' => $validPaidTotal,
                'status' => $newStatus,
            ]);

            AuditLog::record('PAYMENT_VOIDED', $payment, null, [
                'payment_number' => $payment->payment_number,
                'invoice_number' => $lockedInvoice->invoice_number,
                'amount' => $payment->amount,
                'reason' => $reason,
                'new_invoice_status' => $newStatus,
            ], $actor->id);
        });
    }

    public function refundPayment(Payment $payment, float $refundAmount, string $reason, User $actor): Payment
    {
        return DB::transaction(function () use ($payment, $refundAmount, $reason, $actor) {
            $lockedPayment = Payment::where('id', $payment->id)->lockForUpdate()->firstOrFail();
            $lockedInvoice = Invoice::where('id', $lockedPayment->invoice_id)->lockForUpdate()->firstOrFail();

            $maxRefundable = $lockedPayment->amount - $lockedPayment->refund_amount;
            if ($refundAmount <= 0 || $refundAmount > $maxRefundable) {
                throw new RuntimeException("Jumlah refund (Rp " . number_format($refundAmount, 0, ',', '.') . ") tidak valid. Maksimum refund: Rp " . number_format($maxRefundable, 0, ',', '.'));
            }

            $newRefundAmount = $lockedPayment->refund_amount + $refundAmount;
            $isFullyRefunded = $newRefundAmount >= $lockedPayment->amount;

            $lockedPayment->update([
                'refund_amount' => $newRefundAmount,
                'refund_reason' => $reason,
                'refunded_by' => $actor->id,
                'refunded_at' => now(),
                'status' => $isFullyRefunded ? Payment::STATUS_REFUNDED : Payment::STATUS_PAID,
                'notes' => trim(($lockedPayment->notes ? $lockedPayment->notes . ' | ' : '') . "Refund: Rp " . number_format($refundAmount, 0, ',', '.') . " ({$reason})"),
            ]);

            $newPaidTotal = max(0, $lockedInvoice->paid_amount - $refundAmount);
            $newStatus = $newPaidTotal <= 0
                ? Invoice::STATUS_ISSUED
                : ($newPaidTotal >= $lockedInvoice->total_amount ? Invoice::STATUS_PAID : Invoice::STATUS_PARTIALLY_PAID);

            $lockedInvoice->update([
                'paid_amount' => $newPaidTotal,
                'status' => $newStatus,
            ]);

            AuditLog::record('PAYMENT_REFUNDED', $lockedPayment, [
                'paid_amount' => $lockedInvoice->paid_amount + $refundAmount,
            ], [
                'payment_number' => $lockedPayment->payment_number,
                'invoice_number' => $lockedInvoice->invoice_number,
                'refund_amount' => $refundAmount,
                'total_refunded' => $newRefundAmount,
                'reason' => $reason,
                'new_invoice_status' => $newStatus,
            ], $actor->id);

            return $lockedPayment;
        });
    }
}
