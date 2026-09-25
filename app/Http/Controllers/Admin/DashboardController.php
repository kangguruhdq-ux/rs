<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\Invoice;
use App\Models\LabOrder;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Queue;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = date('Y-m-d');

        // Strictly real database queries (No fake statistics)
        $metrics = [
            'total_patients' => Patient::count(),
            'today_appointments' => Appointment::where('appointment_date', $today)->count(),
            'today_queues_waiting' => Queue::where('queue_date', $today)->where('status', Queue::STATUS_WAITING)->count(),
            'doctors_count' => Doctor::where('status', 'ACTIVE')->count(),
            'pending_prescriptions' => Prescription::where('status', Prescription::STATUS_PENDING)->count(),
            'pending_lab_orders' => LabOrder::whereIn('status', [LabOrder::STATUS_ORDERED, LabOrder::STATUS_SAMPLE_COLLECTED])->count(),
            'active_admissions' => Admission::where('status', Admission::STATUS_ACTIVE)->count(),
            'unpaid_invoices_amount' => (float) Invoice::whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])->sum('total_amount'),
            'unpaid_invoices_count' => Invoice::whereIn('status', [Invoice::STATUS_ISSUED, Invoice::STATUS_PARTIALLY_PAID])->count(),
            'low_stock_medicines' => Medicine::whereColumn('stock', '<=', 'minimum_stock')->count(),
        ];

        $recentAppointments = Appointment::with(['patient', 'clinic', 'doctor'])
            ->latest()
            ->take(5)
            ->get();

        $recentInvoices = Invoice::with('patient')
            ->latest('issue_date')
            ->take(5)
            ->get();

        $clinics = Clinic::withCount(['appointments as today_count' => fn($q) => $q->where('appointment_date', $today)])
            ->get();

        return view('admin.dashboard', compact('metrics', 'recentAppointments', 'recentInvoices', 'clinics'));
    }
}
