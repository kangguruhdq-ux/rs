<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\RadiologyOrder;
use App\Models\RadiologyResult;
use App\Services\RadiologyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RadiologyController extends Controller
{
    public function __construct(protected RadiologyService $radiologyService) {}

    public function index(Request $request): View
    {
        $status = $request->input('status', 'ALL');
        $search = $request->input('search');

        $query = RadiologyOrder::with(['patient', 'doctor', 'result.verifier'])->latest();

        if ($status !== 'ALL') {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'LIKE', "%{$search}%")
                  ->orWhere('exam_type', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', function ($pq) use ($search) {
                      $pq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('patient_number', 'LIKE', "%{$search}%")
                         ->orWhere('nik', 'LIKE', "%{$search}%");
                  });
            });
        }

        $orders = $query->paginate(15)->withQueryString();

        $counts = [
            'all' => RadiologyOrder::count(),
            'ordered' => RadiologyOrder::where('status', RadiologyOrder::STATUS_ORDERED)->count(),
            'scheduled' => RadiologyOrder::where('status', RadiologyOrder::STATUS_SCHEDULED)->count(),
            'checked_in' => RadiologyOrder::where('status', RadiologyOrder::STATUS_CHECKED_IN)->count(),
            'in_progress' => RadiologyOrder::where('status', RadiologyOrder::STATUS_IN_PROGRESS)->count(),
            'result_pending' => RadiologyOrder::where('status', RadiologyOrder::STATUS_RESULT_PENDING)->count(),
            'completed' => RadiologyOrder::where('status', RadiologyOrder::STATUS_COMPLETED)->count(),
            'cancelled' => RadiologyOrder::where('status', RadiologyOrder::STATUS_CANCELLED)->count(),
        ];

        $patients = Patient::orderBy('full_name')->get(['id', 'patient_number', 'full_name', 'nik']);
        $doctors = Doctor::where('status', 'ACTIVE')->orderBy('full_name')->get(['id', 'full_name', 'specialization']);

        return view('staff.radiology.index', compact('orders', 'status', 'counts', 'patients', 'doctors'));
    }

    public function show(RadiologyOrder $radiologyOrder): View
    {
        Gate::authorize('view', $radiologyOrder);

        $radiologyOrder->load(['patient', 'doctor', 'medicalRecord', 'result.verifier']);

        return view('staff.radiology.show', ['order' => $radiologyOrder]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'nullable|exists:doctors,id',
            'exam_type' => 'required|string|max:150',
            'priority' => 'required|in:ROUTINE,URGENT,STAT',
            'clinical_indication' => 'required|string|max:1000',
        ]);

        try {
            $order = $this->radiologyService->createOrder(
                $validated,
                $validated['doctor_id'] ? Doctor::find($validated['doctor_id']) : null,
                Auth::user()
            );

            return redirect()->route('staff.radiology.show', $order)
                ->with('success', "Order radiologi {$order->order_number} berhasil dibuat.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['radiology' => $e->getMessage()]);
        }
    }

    public function schedule(Request $request, RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('process', $radiologyOrder);

        $request->validate([
            'scheduled_at' => 'required|date',
        ]);

        $this->radiologyService->schedule($radiologyOrder, $request->input('scheduled_at'), Auth::user());

        return back()->with('success', "Pemeriksaan untuk order {$radiologyOrder->order_number} telah dijadwalkan.");
    }

    public function checkIn(RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('process', $radiologyOrder);

        $this->radiologyService->checkIn($radiologyOrder, Auth::user());

        return back()->with('success', "Pasien order {$radiologyOrder->order_number} telah check-in di loket radiologi.");
    }

    public function startExam(RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('process', $radiologyOrder);

        $this->radiologyService->startExamination($radiologyOrder, Auth::user());

        return back()->with('success', "Pemeriksaan foto/scan {$radiologyOrder->order_number} sedang berlangsung.");
    }

    public function submitResult(Request $request, RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('process', $radiologyOrder);

        $validated = $request->validate([
            'findings' => 'required|string',
            'impression' => 'required|string',
            'radiologist_name' => 'nullable|string|max:150',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,dcm|max:15360',
            'auto_verify' => 'nullable|boolean',
        ]);

        try {
            $autoVerify = $request->boolean('auto_verify', true);
            $this->radiologyService->submitResult(
                $radiologyOrder,
                $validated,
                $request->file('attachment'),
                Auth::user(),
                $autoVerify
            );

            return redirect()->route('staff.radiology.show', $radiologyOrder)
                ->with('success', "Hasil ekspertise radiologi untuk order {$radiologyOrder->order_number} berhasil disimpan" . ($autoVerify ? " dan diverifikasi." : "."));
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['radiology' => $e->getMessage()]);
        }
    }

    public function verify(RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('verify', $radiologyOrder);

        if (! $radiologyOrder->result) {
            return back()->withErrors(['radiology' => 'Hasil pemeriksaan belum diisi.']);
        }

        $this->radiologyService->verifyResult($radiologyOrder->result, Auth::user());

        return back()->with('success', "Hasil radiologi {$radiologyOrder->order_number} telah disahkan dan diverifikasi.");
    }

    public function amend(Request $request, RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('verify', $radiologyOrder);

        $validated = $request->validate([
            'amendment_reason' => 'required|string|min:5|max:1000',
            'findings' => 'required|string',
            'impression' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,dcm|max:15360',
        ]);

        if (! $radiologyOrder->result) {
            return back()->withErrors(['radiology' => 'Hasil radiologi belum ada untuk diamandemen.']);
        }

        try {
            $this->radiologyService->amendResult(
                $radiologyOrder->result,
                $validated,
                $validated['amendment_reason'],
                $request->file('attachment'),
                Auth::user()
            );

            return redirect()->route('staff.radiology.show', $radiologyOrder)
                ->with('success', "Koreksi/amendemen hasil radiologi {$radiologyOrder->order_number} berhasil disimpan dengan jejak audit.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['radiology' => $e->getMessage()]);
        }
    }

    public function cancel(Request $request, RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('process', $radiologyOrder);

        $request->validate([
            'cancel_reason' => 'required|string|max:500',
        ]);

        $this->radiologyService->cancelOrder($radiologyOrder, $request->input('cancel_reason'), Auth::user());

        return back()->with('success', "Order radiologi {$radiologyOrder->order_number} telah dibatalkan.");
    }

    public function downloadAttachment(RadiologyOrder $radiologyOrder): StreamedResponse
    {
        Gate::authorize('view', $radiologyOrder);

        $result = $radiologyOrder->result;
        if (! $result || ! $result->file_path || ! Storage::disk('local')->exists($result->file_path)) {
            abort(404, 'File citra/ekspertise radiologi tidak ditemukan.');
        }

        $extension = pathinfo($result->file_path, PATHINFO_EXTENSION);
        $filename = "Hasil-Radiologi-{$radiologyOrder->order_number}.{$extension}";

        return Storage::disk('local')->download($result->file_path, $filename);
    }

    public function destroy(RadiologyOrder $radiologyOrder): RedirectResponse
    {
        Gate::authorize('process', $radiologyOrder);

        $orderNum = $radiologyOrder->order_number;

        if ($radiologyOrder->result) {
            if ($radiologyOrder->result->file_path && Storage::disk('local')->exists($radiologyOrder->result->file_path)) {
                Storage::disk('local')->delete($radiologyOrder->result->file_path);
            }
            $radiologyOrder->result->delete();
        }

        $radiologyOrder->delete();

        return redirect()->route('staff.radiology.index')->with('success', "Order radiologi {$orderNum} berhasil dihapus.");
    }
}
