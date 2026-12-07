<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Patient;
use App\Models\Payment;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashierWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $cashierUser;
    protected User $patientUser;
    protected Patient $patient;
    protected Invoice $invoice;

    protected function setUp(): void
    {
        parent::setUp();

        $this->cashierUser = User::factory()->create([
            'role' => User::ROLE_CASHIER,
            'email' => 'cashier.test@example.com',
        ]);

        $this->patientUser = User::factory()->create([
            'role' => User::ROLE_PATIENT,
            'email' => 'patient.cashier@example.com',
        ]);
        $this->patient = Patient::create([
            'user_id' => $this->patientUser->id,
            'patient_number' => Patient::generatePatientNumber(),
            'nik' => '3171017777770001',
            'full_name' => 'Pasien Cashier Test',
            'date_of_birth' => '1985-05-05',
            'gender' => 'L',
            'phone' => '081299998888',
            'address' => 'Jl. Kesehatan No. 99',
        ]);

        $this->invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'patient_id' => $this->patient->id,
            'issue_date' => date('Y-m-d'),
            'due_date' => date('Y-m-d', strtotime('+3 days')),
            'subtotal' => 250000,
            'total_amount' => 250000,
            'paid_amount' => 0,
            'status' => Invoice::STATUS_ISSUED,
        ]);

        InvoiceItem::create([
            'invoice_id' => $this->invoice->id,
            'item_type' => InvoiceItem::TYPE_CONSULTATION,
            'item_name' => 'Konsultasi Dokter Spesialis',
            'quantity' => 1,
            'unit_price' => 250000,
            'total_price' => 250000,
        ]);
    }

    public function test_cashier_can_access_dashboard_and_invoices(): void
    {
        $response = $this->actingAs($this->cashierUser)->get(route('staff.cashier.index'));
        $response->assertStatus(200);
        $response->assertSee('Loket Kasir');
        $response->assertSee($this->invoice->invoice_number);
    }

    public function test_cashier_can_process_payment_and_view_receipt(): void
    {
        $response = $this->actingAs($this->cashierUser)
            ->post(route('staff.cashier.payment', $this->invoice), [
                'amount' => 250000,
                'payment_method' => 'CASH',
                'notes' => 'Pembayaran lunas tunai di loket',
            ]);

        $this->invoice->refresh();
        $this->assertEquals(Invoice::STATUS_PAID, $this->invoice->status);
        $this->assertEquals(250000, (float) $this->invoice->paid_amount);

        $payment = $this->invoice->payments()->latest()->first();
        $this->assertNotNull($payment);
        $this->assertNotNull($payment->receipt_number);
        $response->assertRedirect(route('staff.cashier.receipt', $payment));

        // Test Receipt Page
        $receiptResponse = $this->actingAs($this->cashierUser)->get(route('staff.cashier.receipt', $payment));
        $receiptResponse->assertStatus(200);
        $receiptResponse->assertSee($payment->receipt_number);
        $receiptResponse->assertSee('Pasien Cashier Test');
    }

    public function test_payment_idempotency_prevents_duplicate_charge(): void
    {
        $billingService = app(BillingService::class);
        $txnId = 'TRX_IDEMP_TEST_12345';

        // First payment
        $payment1 = $billingService->recordPayment(
            $this->invoice,
            100000,
            'QRIS',
            $txnId,
            null,
            $this->cashierUser
        );

        $this->assertEquals(100000, (float) $this->invoice->fresh()->paid_amount);

        // Second payment with same transaction_id (idempotency check)
        $payment2 = $billingService->recordPayment(
            $this->invoice,
            100000,
            'QRIS',
            $txnId,
            null,
            $this->cashierUser
        );

        // Must return the exact same payment record without double-charging
        $this->assertEquals($payment1->id, $payment2->id);
        $this->assertEquals(100000, (float) $this->invoice->fresh()->paid_amount);
    }

    public function test_cashier_can_void_payment(): void
    {
        $billingService = app(BillingService::class);
        $payment = $billingService->recordPayment(
            $this->invoice,
            250000,
            'DEBIT',
            'REF_DEBIT_999',
            null,
            $this->cashierUser
        );

        $this->assertEquals(Invoice::STATUS_PAID, $this->invoice->fresh()->status);

        // Void the payment
        $response = $this->actingAs($this->cashierUser)
            ->post(route('staff.cashier.void', $payment), [
                'void_reason' => 'Salah input nominal pada mesin EDC',
            ]);

        $response->assertRedirect();
        $this->assertEquals(Invoice::STATUS_ISSUED, $this->invoice->fresh()->status);
        $this->assertEquals(0, (float) $this->invoice->fresh()->paid_amount);
        $this->assertEquals(Payment::STATUS_REFUNDED, $payment->fresh()->status);
    }
}
