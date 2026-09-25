<?php

namespace App\Services\Payment;

use App\Models\Invoice;

interface PaymentGatewayInterface
{
    /**
     * Create payment transaction token/payload for an invoice
     */
    public function createCharge(Invoice $invoice, array $options = []): array;

    /**
     * Verify and process incoming webhook callback
     */
    public function verifyWebhook(array $payload, ?string $signature): array;
}
