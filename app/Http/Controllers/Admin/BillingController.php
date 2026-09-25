<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\BillingService;
use App\Services\DocumentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BillingController extends Controller
{
    public function __construct(
        protected BillingService $billingService,
        protected DocumentService $documentService
    ) {}

    public function index(Request $request): View
    {
        $query = Invoice::with(['patient', 'payments'])->latest('issue_date');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('full_name', 'LIKE', "%{$search}%")->orWhere('patient_number', 'LIKE', "%{$search}%"));
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $invoices = $query->paginate(15)->withQueryString();

        $stats = [
            'total_invoiced' => (float) Invoice::sum('total_amount'),
            'total_paid' => (float) Invoice::sum('paid_amount'),
            'unpaid_count' => Invoice::whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])->count(),
        ];

        return view('admin.billing.index', compact('invoices', 'stats'));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['patient', 'items', 'payments.recordedBy', 'appointment.clinic', 'appointment.doctor']);
        return view('admin.billing.show', compact('invoice'));
    }

    public function recordPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:CASH,TRANSFER,DEBIT,BPJS,INSURANCE'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
        ]);

        try {
            $this->billingService->recordPayment(
                $invoice,
                (float) $validated['amount'],
                $validated['payment_method'],
                $validated['transaction_id'] ?? null,
                null,
                Auth::user()
            );

            return back()->with('success', 'Pembayaran berhasil dicatat.');
        } catch (\Throwable $e) {
            return back()->withErrors(['payment' => $e->getMessage()]);
        }
    }

    public function downloadPdf(Invoice $invoice): StreamedResponse
    {
        $document = $this->documentService->generateInvoicePdf($invoice);

        return Storage::disk('local')->download(
            $document->file_path,
            "Kwitansi_{$invoice->invoice_number}.pdf",
            ['Content-Type' => 'application/pdf']
        );
    }
}
