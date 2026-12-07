<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Surgery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SurgeryController extends Controller
{
    public function index(): View
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            abort(403, 'Profil pasien tidak ditemukan.');
        }

        $upcomingSurgeries = Surgery::where('patient_id', $patient->id)
            ->whereIn('status', [Surgery::STATUS_REQUESTED, Surgery::STATUS_PRE_OP, Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY, Surgery::STATUS_IN_PROGRESS, Surgery::STATUS_RECOVERY])
            ->with(['doctor.user', 'operatingRoom', 'preop', 'consent'])
            ->latest('proposed_date')
            ->get();

        $pastSurgeries = Surgery::where('patient_id', $patient->id)
            ->whereIn('status', [Surgery::STATUS_COMPLETED, Surgery::STATUS_CANCELLED])
            ->with(['doctor.user', 'operatingRoom', 'record'])
            ->latest('proposed_date')
            ->paginate(10);

        return view('patient.surgeries.index', compact('upcomingSurgeries', 'pastSurgeries'));
    }

    public function show(Surgery $surgery): View
    {
        Gate::authorize('view', $surgery);

        $surgery->load([
            'doctor.user',
            'anesthesiologist.user',
            'operatingRoom',
            'preop',
            'consent',
            'record',
            'recovery',
            'admission.bed.room.ward',
        ]);

        return view('patient.surgeries.show', compact('surgery'));
    }
}
