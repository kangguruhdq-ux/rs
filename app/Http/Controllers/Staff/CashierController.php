<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Setting;
use App\Services\BillingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function __construct(protected BillingService $billingService) {}

    public function index(Request $request): View
    {
        $status = $request->input('status', 'UNPAID');
        $search = $request->input('search');

        $query = Invoice::with(['patient', 'payments'])->latest('issue_date');

        if ($status === 'UNPAID') {
            $query->whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID]);
        } elseif ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', function ($pq) use ($search) {
                      $pq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('patient_number', 'LIKE', "%{$search}%")
                         ->orWhere('nik', 'LIKE', "%{$search}%");
                  });
            });
        }

        $invoices = $query->paginate(15)->withQueryString();

        $today = date('Y-m-d');
        $todayPayments = Payment::whereDate('payment_date', $today)
            ->where('status', Payment::STATUS_PAID);

        $counts = [
            'unpaid' => Invoice::whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])->count(),
            'paid' => Invoice::where('status', Invoice::STATUS_PAID)->count(),
            'all' => Invoice::count(),
            'today_revenue' => (float) $todayPayments->sum('amount'),
            'today_transactions' => (int) $todayPayments->count(),
            'total_receivable' => (float) Invoice::whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])
                ->selectRaw('SUM(total_amount - paid_amount) as remaining')
                ->value('remaining') ?? 0,
        ];

        return view('staff.cashier.index', compact('invoices', 'status', 'counts'));
    }

    public function show(Invoice $invoice): View
    {
        $invoice->load(['patient', 'items', 'payments.recordedBy', 'appointment.clinic', 'appointment.doctor', 'admission.bed.room.ward']);

        return view('staff.cashier.show', compact('invoice'));
    }

    public function processPayment(Request $request, Invoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['required', 'in:CASH,TRANSFER,DEBIT,QRIS,BPJS,ASURANSI'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
            'idempotency_key' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $payment = $this->billingService->recordPayment(
                $invoice,
                (float) $validated['amount'],
                $validated['payment_method'],
                $validated['transaction_id'] ?? null,
                [
                    'idempotency_key' => $validated['idempotency_key'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                ],
                Auth::user()
            );

            return redirect()->route('staff.cashier.receipt', $payment)
                ->with('success', "Pembayaran sebesar Rp " . number_format($payment->amount, 0, ',', '.') . " berhasil diterima. Kwitansi: {$payment->receipt_number}");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['payment' => $e->getMessage()]);
        }
    }

    public function receipt(Payment $payment): View
    {
        $payment->load(['invoice.patient', 'invoice.items', 'invoice.appointment.doctor', 'invoice.admission.bed', 'recordedBy']);

        $hospital = [
            'name' => Setting::get('hospital_name', 'NEOS HOSPITAL'),
            'address' => Setting::get('hospital_address', 'Jl. Merdeka Sehat No. 128, Jakarta'),
            'phone' => Setting::get('hospital_phone', '(021) 555-0199'),
            'logo' => Setting::getLogoUrl(),
        ];

        return view('staff.cashier.receipt', compact('payment', 'hospital'));
    }

    public function voidPayment(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'void_reason' => 'required|string|min:5|max:500',
        ]);

        try {
            $this->billingService->voidPayment($payment, $request->input('void_reason'), Auth::user());

            return back()->with('success', "Transaksi pembayaran {$payment->payment_number} berhasil dibatalkan (void). Status invoice telah disesuaikan.");
        } catch (\Throwable $e) {
            return back()->withErrors(['void' => $e->getMessage()]);
        }
    }

    public function refundPayment(Request $request, Payment $payment): RedirectResponse
    {
        $request->validate([
            'refund_amount' => 'required|numeric|min:1|max:' . $payment->amount,
            'refund_reason' => 'required|string|min:5|max:500',
        ]);

        try {
            $this->billingService->refundPayment($payment, (float) $request->input('refund_amount'), $request->input('refund_reason'), Auth::user());

            return back()->with('success', "Refund pembayaran {$payment->payment_number} sebesar Rp " . number_format($request->input('refund_amount'), 0, ',', '.') . " berhasil diproses.");
        } catch (\Throwable $e) {
            return back()->withErrors(['refund' => $e->getMessage()]);
        }
    }
}
