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

            $payment = Payment::create([
                'payment_number' => $paymentNumber,
                'invoice_id' => $lockedInvoice->id,
                'payment_method' => strtoupper($paymentMethod),
                'amount' => $amount,
                'payment_date' => now(),
                'transaction_id' => $transactionId,
                'status' => Payment::STATUS_PAID,
                'payload' => $payload,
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
}
