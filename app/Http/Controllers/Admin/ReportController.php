<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\Clinic;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Appointments by status
        $statusCounts = Appointment::whereBetween('appointment_date', [$startDate, $endDate])
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        // Clinic utilization
        $clinicStats = Clinic::withCount(['appointments' => function ($q) use ($startDate, $endDate) {
            $q->whereBetween('appointment_date', [$startDate, $endDate]);
        }])->get();

        // Billing totals
        $revenue = (float) Payment::whereBetween('payment_date', ["{$startDate} 00:00:00", "{$endDate} 23:59:59"])
            ->where('status', Payment::STATUS_PAID)
            ->sum('amount');

        $invoiced = (float) Invoice::whereBetween('issue_date', [$startDate, $endDate])
            ->sum('total_amount');

        return view('admin.reports.index', compact(
            'startDate',
            'endDate',
            'statusCounts',
            'clinicStats',
            'revenue',
            'invoiced'
        ));
    }

    public function exportAppointments(Request $request): StreamedResponse
    {
        $startDate = $request->input('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $filename = "Laporan_Appointment_{$startDate}_sampai_{$endDate}.csv";

        return response()->streamDownload(function () use ($startDate, $endDate) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Booking', 'No Antrean', 'Tanggal', 'Jam', 'Nama Pasien', 'No RM', 'Poliklinik', 'Dokter', 'Status']);

            Appointment::with(['patient', 'clinic', 'doctor'])
                ->whereBetween('appointment_date', [$startDate, $endDate])
                ->chunk(200, function ($appointments) use ($handle) {
                    foreach ($appointments as $appt) {
                        fputcsv($handle, [
                            $appt->booking_code,
                            $appt->queue_number,
                            $appt->appointment_date->format('Y-m-d'),
                            $appt->appointment_time,
                            $appt->patient->full_name,
                            $appt->patient->patient_number,
                            $appt->clinic->name,
                            $appt->doctor->full_name,
                            $appt->status,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
