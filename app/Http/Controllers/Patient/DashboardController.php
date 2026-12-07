<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\MedicalRecord;
use App\Models\Prescription;
use App\Models\Surgery;
use App\Services\PatientTimelineService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected PatientTimelineService $timelineService) {}

    public function index(): View
    {
        $patient = Auth::user()->patient;

        if (! $patient) {
            abort(403, 'Profil pasien tidak ditemukan untuk akun ini.');
        }

        $upcomingAppointments = Appointment::where('patient_id', $patient->id)
            ->whereIn('status', [Appointment::STATUS_CONFIRMED, Appointment::STATUS_CHECKED_IN, Appointment::STATUS_IN_CONSULTATION])
            ->where('appointment_date', '>=', date('Y-m-d'))
            ->with(['doctor', 'clinic', 'queue'])
            ->orderBy('appointment_date')
            ->orderBy('appointment_time')
            ->take(3)
            ->get();

        $activeQueue = Appointment::where('patient_id', $patient->id)
            ->where('appointment_date', date('Y-m-d'))
            ->whereIn('status', [Appointment::STATUS_CONFIRMED, Appointment::STATUS_CHECKED_IN, Appointment::STATUS_IN_CONSULTATION])
            ->with(['doctor', 'clinic', 'queue'])
            ->first();

        // Inpatient Active Stay
        $activeAdmission = Admission::where('patient_id', $patient->id)
            ->where('status', Admission::STATUS_ACTIVE)
            ->with(['doctor.user', 'bed.room.ward', 'doctorVisits.doctor.user'])
            ->first();

        // Active or Scheduled Surgery
        $activeSurgery = Surgery::where('patient_id', $patient->id)
            ->whereIn('status', [
                Surgery::STATUS_REQUESTED,
                Surgery::STATUS_PRE_OP,
                Surgery::STATUS_SCHEDULED,
                Surgery::STATUS_READY,
                Surgery::STATUS_IN_PROGRESS,
                Surgery::STATUS_RECOVERY,
            ])
            ->with(['doctor.user', 'operatingRoom', 'preop', 'consent'])
            ->latest('proposed_date')
            ->first();

        $recentRecords = MedicalRecord::where('patient_id', $patient->id)
            ->with('doctor')
            ->latest('visit_date')
            ->take(3)
            ->get();

        $unpaidInvoices = Invoice::where('patient_id', $patient->id)
            ->whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])
            ->latest('issue_date')
            ->get();

        $recentPrescriptions = Prescription::where('patient_id', $patient->id)
            ->with(['doctor', 'items.medicine'])
            ->latest()
            ->take(3)
            ->get();

        $recentLabOrders = LabOrder::where('patient_id', $patient->id)
            ->with(['doctor', 'items', 'result'])
            ->latest()
            ->take(3)
            ->get();

        $timelinePreview = $this->timelineService->getTimeline($patient)->take(5);

        return view('patient.dashboard', compact(
            'patient',
            'upcomingAppointments',
            'activeQueue',
            'activeAdmission',
            'activeSurgery',
            'recentRecords',
            'unpaidInvoices',
            'recentPrescriptions',
            'recentLabOrders',
            'timelinePreview'
        ));
    }
}
