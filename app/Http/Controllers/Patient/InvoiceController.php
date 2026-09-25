<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Services\BillingService;
use App\Services\DocumentService;
use App\Services\Payment\SimulatorPaymentGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InvoiceController extends Controller
{
    public function __construct(
        protected BillingService $billingService,
        protected DocumentService $documentService,
        protected SimulatorPaymentGateway $paymentGateway
    ) {}

    public function index(): View
    {
        $patient = Auth::user()->patient;

        $invoices = Invoice::where('patient_id', $patient->id)
            ->with(['items', 'payments'])
            ->latest('issue_date')
            ->paginate(10);

        return view('patient.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);

        $invoice->load(['items', 'payments', 'appointment.clinic', 'appointment.doctor']);

        return view('patient.invoices.show', compact('invoice'));
    }

    public function downloadPdf(Invoice $invoice): StreamedResponse
    {
        Gate::authorize('view', $invoice);

        $document = $this->documentService->generateInvoicePdf($invoice);

        return Storage::disk('local')->download(
            $document->file_path,
            "Invoice_{$invoice->invoice_number}.pdf",
            ['Content-Type' => 'application/pdf']
        );
    }

    /**
     * Show simulated payment gateway checkout screen
     */
    public function paySimulator(Request $request, Invoice $invoice): View
    {
        Gate::authorize('view', $invoice);

        $charge = $this->paymentGateway->createCharge($invoice);

        return view('patient.invoices.pay-simulator', compact('invoice', 'charge'));
    }

    /**
     * Process simulated payment confirmation
     */
    public function processSimulatorPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        Gate::authorize('view', $invoice);

        $orderId = $request->input('order_id');
        $paymentMethod = $request->input('payment_method', 'VIRTUAL_ACCOUNT');
        $unpaidAmount = max(0, $invoice->total_amount - $invoice->paid_amount);

        if ($unpaidAmount <= 0) {
            return redirect()->route('patient.invoices.show', $invoice)->with('info', 'Tagihan ini telah lunas.');
        }

        try {
            $this->billingService->recordPayment(
                $invoice,
                $unpaidAmount,
                $paymentMethod,
                $orderId,
                ['simulated_at' => now()->toIso8601String(), 'ip' => $request->ip()],
                Auth::user()
            );

            return redirect()->route('patient.invoices.show', $invoice)
                ->with('success', 'Pembayaran sebesar Rp ' . number_format($unpaidAmount, 0, ',', '.') . ' telah berhasil dikonfirmasi.');
        } catch (\Throwable $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        }
    }
}
