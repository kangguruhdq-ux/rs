<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Invoice;
use App\Services\BillingService;
use App\Services\Payment\SimulatorPaymentGateway;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __construct(
        protected SimulatorPaymentGateway $paymentGateway,
        protected BillingService $billingService
    ) {}

    public function handle(Request $request): JsonResponse
    {
        $payload = $request->all();
        $signature = $request->header('X-Signature') ?: $request->input('signature');

        try {
            $verified = $this->paymentGateway->verifyWebhook($payload, $signature);

            $invoice = Invoice::where('invoice_number', $verified['invoice_number'])->first();

            if (! $invoice) {
                return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
            }

            if ($verified['status'] === 'PAID') {
                $this->billingService->recordPayment(
                    $invoice,
                    $verified['amount'],
                    $verified['payment_method'],
                    $verified['transaction_id'],
                    $payload,
                    null
                );
            }

            AuditLog::record('PAYMENT_WEBHOOK_PROCESSED', $invoice, null, [
                'transaction_id' => $verified['transaction_id'],
                'amount' => $verified['amount'],
            ], null);

            return response()->json(['success' => true, 'message' => 'Webhook processed successfully']);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }
}
