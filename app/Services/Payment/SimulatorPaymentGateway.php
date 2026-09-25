<?php

namespace App\Services\Payment;

use App\Models\Invoice;
use RuntimeException;

class SimulatorPaymentGateway implements PaymentGatewayInterface
{
    private string $serverKey;

    public function __construct(?string $serverKey = null)
    {
        $this->serverKey = $serverKey ?: config('app.key', 'simulator_secret_key');
    }

    public function createCharge(Invoice $invoice, array $options = []): array
    {
        $orderId = $invoice->invoice_number . '-' . time();
        $amount = (int) $invoice->total_amount;

        // Signature generated based on order_id + amount + server key
        $signature = hash_hmac('sha256', "{$orderId}|{$amount}|pending", $this->serverKey);

        return [
            'gateway' => 'simulator',
            'order_id' => $orderId,
            'gross_amount' => $amount,
            'payment_url' => url("/patient/invoices/{$invoice->id}/pay/simulator?order_id={$orderId}&sig={$signature}"),
            'signature' => $signature,
        ];
    }

    public function verifyWebhook(array $payload, ?string $signature): array
    {
        $orderId = $payload['order_id'] ?? null;
        $amount = $payload['gross_amount'] ?? null;
        $statusCode = $payload['transaction_status'] ?? null;

        if (! $orderId || ! $amount || ! $statusCode) {
            throw new RuntimeException('Invalid webhook payload structure.');
        }

        $expectedSig = hash_hmac('sha256', "{$orderId}|{$amount}|{$statusCode}", $this->serverKey);

        if (! hash_equals($expectedSig, (string) $signature)) {
            throw new RuntimeException('Invalid webhook signature verification failed.');
        }

        return [
            'is_valid' => true,
            'order_id' => $orderId,
            'invoice_number' => explode('-', $orderId)[0] . '-' . explode('-', $orderId)[1] . '-' . explode('-', $orderId)[2],
            'amount' => (float) $amount,
            'status' => $statusCode === 'settlement' || $statusCode === 'capture' ? 'PAID' : 'PENDING',
            'transaction_id' => $payload['transaction_id'] ?? ('SIM-' . strtoupper(bin2hex(random_bytes(6)))),
            'payment_method' => $payload['payment_type'] ?? 'VIRTUAL_ACCOUNT',
        ];
    }

    public function generateSignature(string $orderId, int|float $amount, string $status): string
    {
        return hash_hmac('sha256', "{$orderId}|{$amount}|{$status}", $this->serverKey);
    }
}
