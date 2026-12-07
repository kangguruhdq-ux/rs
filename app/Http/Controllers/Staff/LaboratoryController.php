<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubmitLabResultRequest;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Services\LaboratoryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LaboratoryController extends Controller
{
    public function __construct(protected LaboratoryService $labService) {}

    public function index(Request $request): View
    {
        $status = $request->input('status', 'ORDERED');

        $orders = LabOrder::where('status', $status)
            ->with(['patient', 'doctor', 'items', 'result'])
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $counts = [
            'ordered' => LabOrder::where('status', LabOrder::STATUS_ORDERED)->count(),
            'sample_collected' => LabOrder::where('status', LabOrder::STATUS_SAMPLE_COLLECTED)->count(),
            'result_ready' => LabOrder::where('status', LabOrder::STATUS_RESULT_READY)->count(),
            'verified' => LabOrder::where('status', LabOrder::STATUS_VERIFIED)->count(),
        ];

        return view('staff.laboratory.index', compact('orders', 'status', 'counts'));
    }

    public function show(LabOrder $labOrder): View
    {
        $labOrder->load(['patient', 'doctor', 'items', 'result.items', 'result.verifiedBy', 'medicalRecord']);
        return view('staff.laboratory.show', ['order' => $labOrder]);
    }

    public function collectSample(LabOrder $labOrder): RedirectResponse
    {
        try {
            $this->labService->collectSample($labOrder, Auth::user());
            return back()->with('success', "Sampel untuk order {$labOrder->order_number} berhasil diambil.");
        } catch (\Throwable $e) {
            return back()->withErrors(['lab' => $e->getMessage()]);
        }
    }

    public function submitResult(SubmitLabResultRequest $request, LabOrder $labOrder): RedirectResponse
    {
        try {
            $attachmentPath = null;
            if ($request->hasFile('attachment')) {
                $file = $request->file('attachment');
                $filename = 'lab_' . $labOrder->order_number . '_' . time() . '.' . $file->getClientOriginalExtension();
                $attachmentPath = $file->storeAs('lab_results', $filename, 'local');
            }

            $resultData = [
                'conclusion' => $request->input('conclusion'),
                'attachment_path' => $attachmentPath,
                'items' => $request->input('items', []),
            ];

            $result = $this->labService->submitResult($labOrder, $resultData, Auth::user());

            // Auto-verify if user is lab staff/admin
            $this->labService->verifyResult($result, Auth::user());

            return redirect()->route('staff.laboratory.show', $labOrder)
                ->with('success', "Hasil tes laboratorium untuk order {$labOrder->order_number} telah disimpan dan diverifikasi.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['lab' => $e->getMessage()]);
        }
    }

    public function downloadAttachment(LabOrder $labOrder): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $result = $labOrder->result;
        if (! $result || ! $result->attachment_path || ! \Illuminate\Support\Facades\Storage::disk('local')->exists($result->attachment_path)) {
            abort(404, 'Lampiran hasil laboratorium tidak ditemukan.');
        }

        $extension = pathinfo($result->attachment_path, PATHINFO_EXTENSION);
        $filename = "Hasil-Lab-{$labOrder->order_number}.{$extension}";

        return \Illuminate\Support\Facades\Storage::disk('local')->download($result->attachment_path, $filename);
    }

    public function destroy(LabOrder $labOrder): RedirectResponse
    {
        $orderNumber = $labOrder->order_number;

        if ($labOrder->result) {
            if ($labOrder->result->attachment_path && Storage::disk('local')->exists($labOrder->result->attachment_path)) {
                Storage::disk('local')->delete($labOrder->result->attachment_path);
            }
            $labOrder->result->items()->delete();
            $labOrder->result->delete();
        }

        $labOrder->items()->delete();
        $labOrder->delete();

        return redirect()->route('staff.laboratory.index')->with('success', "Riwayat order lab {$orderNumber} berhasil dihapus.");
    }
}
