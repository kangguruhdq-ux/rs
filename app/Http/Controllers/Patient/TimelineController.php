<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Services\PatientTimelineService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TimelineController extends Controller
{
    public function __construct(protected PatientTimelineService $timelineService) {}

    public function index(Request $request): View
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        $direction = $request->input('order', 'desc') === 'asc' ? 'asc' : 'desc';
        $timeline = $this->timelineService->getTimeline($patient, $direction);

        if ($request->filled('type') && $request->type !== 'ALL') {
            $timeline = $timeline->where('type', $request->type)->values();
        }

        return view('patient.timeline.index', compact('timeline', 'patient'));
    }
}
