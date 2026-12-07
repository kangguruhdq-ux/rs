<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\RadiologyOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RadiologyController extends Controller
{
    public function index(): View
    {
        $patient = Auth::user()->patient;

        $orders = RadiologyOrder::where('patient_id', $patient->id)
            ->with(['doctor', 'result.verifier'])
            ->latest()
            ->paginate(10);

        return view('patient.radiology.index', compact('orders'));
    }

    public function show(RadiologyOrder $radiologyOrder): View
    {
        Gate::authorize('view', $radiologyOrder);

        $radiologyOrder->load(['doctor', 'result.verifier']);

        return view('patient.radiology.show', ['order' => $radiologyOrder]);
    }

    public function download(RadiologyOrder $radiologyOrder): StreamedResponse
    {
        Gate::authorize('view', $radiologyOrder);

        $result = $radiologyOrder->result;
        if (! $result || ! $result->file_path || ! Storage::disk('local')->exists($result->file_path)) {
            abort(404, 'Berkas citra radiologi tidak ditemukan.');
        }

        $extension = pathinfo($result->file_path, PATHINFO_EXTENSION);
        $filename = "Hasil-Radiologi-{$radiologyOrder->order_number}.{$extension}";

        return Storage::disk('local')->download($result->file_path, $filename);
    }
}
