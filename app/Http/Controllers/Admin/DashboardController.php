<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Appointment;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Doctor;
use App\Models\DoctorVisit;
use App\Models\Medicine;
use App\Models\OperatingRoom;
use App\Models\Patient;
use App\Models\Queue;
use App\Models\Surgery;
use App\Models\Ward;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = date('Y-m-d');
        $now = now();

        // A. Executive Overview (Strictly real DB queries)
        $newRegistrationsToday = Patient::whereDate('created_at', $today)->count();
        $outpatientToday = Appointment::where('appointment_date', $today)->count();
        $emergencyToday = Admission::whereDate('admission_date', $today)
            ->where('admission_source', Admission::SOURCE_EMERGENCY)
            ->count();
        $activeInpatient = Admission::where('status', Admission::STATUS_ACTIVE)->count();
        $totalPatientsToday = $newRegistrationsToday + $outpatientToday + $emergencyToday;

        $totalBeds = Bed::count();
        $occupiedBeds = Bed::where('status', Bed::STATUS_OCCUPIED)->count();
        $availableBeds = Bed::where('status', Bed::STATUS_AVAILABLE)->count();
        $reservedBeds = Bed::where('status', Bed::STATUS_RESERVED)->count();
        $maintenanceBeds = Bed::where('status', Bed::STATUS_MAINTENANCE)->count();
        $occupancyRate = $totalBeds > 0 ? round(($occupiedBeds / $totalBeds) * 100, 1) : 0;

        $admissionsToday = Admission::whereDate('admission_date', $today)->count();
        $dischargesToday = Admission::where('status', Admission::STATUS_DISCHARGED)
            ->whereDate('discharge_date', $today)
            ->count();
        $plannedDischarge = Admission::where('status', Admission::STATUS_ACTIVE)
            ->whereNotNull('discharge_date')
            ->count();

        $surgeriesToday = Surgery::whereDate('proposed_date', $today)->count();
        $surgeriesInProgress = Surgery::where('status', Surgery::STATUS_IN_PROGRESS)->count();
        $surgeriesCompletedToday = Surgery::where('status', Surgery::STATUS_COMPLETED)
            ->whereDate('updated_at', $today)
            ->count();

        // B. Inpatient Monitoring by Ward
        $wards = Ward::with(['rooms.beds'])->get()->map(function ($ward) {
            $allBeds = $ward->rooms->flatMap->beds;
            $capacity = $allBeds->count();
            $occupied = $allBeds->where('status', Bed::STATUS_OCCUPIED)->count();
            $available = $allBeds->where('status', Bed::STATUS_AVAILABLE)->count();
            $reserved = $allBeds->where('status', Bed::STATUS_RESERVED)->count();
            $maintenance = $allBeds->where('status', Bed::STATUS_MAINTENANCE)->count();
            $rate = $capacity > 0 ? round(($occupied / $capacity) * 100, 1) : 0;

            return [
                'id' => $ward->id,
                'name' => $ward->name,
                'gender_policy' => $ward->gender_policy,
                'capacity' => $capacity,
                'occupied' => $occupied,
                'available' => $available,
                'reserved' => $reserved,
                'maintenance' => $maintenance,
                'occupancy_rate' => $rate,
            ];
        });

        // D. Today's Surgery Monitoring
        $todaysSurgeries = Surgery::with(['patient', 'doctor.user', 'operatingRoom'])
            ->where(function ($q) use ($today) {
                $q->whereDate('proposed_date', $today)
                  ->orWhereDate('scheduled_start_time', $today)
                  ->orWhereIn('status', [Surgery::STATUS_IN_PROGRESS, Surgery::STATUS_RECOVERY]);
            })
            ->orderByRaw("CASE WHEN status = 'IN_PROGRESS' THEN 1 WHEN status = 'RECOVERY' THEN 2 WHEN status = 'READY' THEN 3 WHEN status = 'SCHEDULED' THEN 4 ELSE 5 END")
            ->take(8)
            ->get();

        // E. Operating Room Availability & Overlap Conflicts Check
        $operatingRooms = OperatingRoom::all()->map(function ($room) use ($today) {
            $inUseSurgery = Surgery::where('operating_room_id', $room->id)
                ->where('status', Surgery::STATUS_IN_PROGRESS)
                ->first();

            $scheduledSurgeriesCount = Surgery::where('operating_room_id', $room->id)
                ->whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY])
                ->whereDate('scheduled_start_time', $today)
                ->count();

            $status = 'AVAILABLE';
            if (!$room->is_active) {
                $status = 'MAINTENANCE';
            } elseif ($inUseSurgery) {
                $status = 'IN_USE';
            } elseif ($scheduledSurgeriesCount > 0) {
                $status = 'SCHEDULED';
            }

            return [
                'id' => $room->id,
                'code' => $room->code,
                'name' => $room->name,
                'room_type' => $room->room_type,
                'status' => $status,
                'current_surgery' => $inUseSurgery,
                'scheduled_count' => $scheduledSurgeriesCount,
            ];
        });

        // Conflict validation in backend: Detect overlapping surgery schedules
        $orConflicts = [];
        $activeScheduled = Surgery::whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY, Surgery::STATUS_IN_PROGRESS])
            ->whereNotNull('operating_room_id')
            ->whereNotNull('scheduled_start_time')
            ->whereNotNull('scheduled_end_time')
            ->get();

        foreach ($activeScheduled as $s1) {
            foreach ($activeScheduled as $s2) {
                if ($s1->id < $s2->id && $s1->operating_room_id === $s2->operating_room_id) {
                    $start1 = Carbon::parse($s1->scheduled_start_time);
                    $end1 = Carbon::parse($s1->scheduled_end_time);
                    $start2 = Carbon::parse($s2->scheduled_start_time);
                    $end2 = Carbon::parse($s2->scheduled_end_time);

                    if ($start1->lessThan($end2) && $end1->greaterThan($start2)) {
                        $orConflicts[] = [
                            'room_id' => $s1->operating_room_id,
                            'room_name' => $s1->operatingRoom->name ?? 'OK',
                            'surgery_1' => $s1->surgery_number . ' (' . $s1->procedure_name . ')',
                            'surgery_2' => $s2->surgery_number . ' (' . $s2->procedure_name . ')',
                            'time_1' => $start1->format('H:i') . ' - ' . $end1->format('H:i'),
                            'time_2' => $start2->format('H:i') . ' - ' . $end2->format('H:i'),
                        ];
                    }
                }
            }
        }

        // G. Doctor Visit Activity Today (SOAP summaries without clinical notes leakage)
        $doctorVisitsToday = DoctorVisit::whereDate('visit_datetime', $today)->count();
        $recentDoctorVisits = DoctorVisit::with(['doctor.user', 'admission.patient', 'admission.bed.room'])
            ->latest('visit_datetime')
            ->take(6)
            ->get();

        // H. Patient Flow Numbers Today
        $patientFlow = [
            'registration' => $totalPatientsToday,
            'outpatient' => $outpatientToday,
            'emergency' => $emergencyToday,
            'admissions' => $admissionsToday,
            'inpatient' => $activeInpatient,
            'discharge' => $dischargesToday,
        ];

        // I. Operational Alert Center
        $alerts = collect();

        if ($occupancyRate >= 85) {
            $alerts->push([
                'severity' => 'WARNING',
                'badge' => 'Kapasitas Kritis',
                'color' => 'amber',
                'source' => 'Bed Management',
                'description' => "Tingkat hunian tempat tidur mencapai {$occupancyRate}%. Sisa tempat tidur tersedia: {$availableBeds}.",
                'timestamp' => now()->format('H:i'),
                'link' => route('admin.inpatient.index'),
                'link_text' => 'Kelola Bed',
            ]);
        }

        foreach ($orConflicts as $conflict) {
            $alerts->push([
                'severity' => 'CRITICAL',
                'badge' => 'Konflik Jadwal OK',
                'color' => 'rose',
                'source' => 'Operating Rooms',
                'description' => "Jadwal tumpang tindih di {$conflict['room_name']}: {$conflict['surgery_1']} ({$conflict['time_1']}) vs {$conflict['surgery_2']} ({$conflict['time_2']}).",
                'timestamp' => now()->format('H:i'),
                'link' => route('admin.surgeries.index'),
                'link_text' => 'Atur Ulang Jadwal',
            ]);
        }

        $lowStockMedicines = Medicine::whereColumn('stock', '<=', 'minimum_stock')->count();
        if ($lowStockMedicines > 0) {
            $alerts->push([
                'severity' => 'INFO',
                'badge' => 'Stok Menipis',
                'color' => 'blue',
                'source' => 'Instalasi Farmasi',
                'description' => "Terdapat {$lowStockMedicines} item obat yang telah mencapai atau di bawah stok minimum.",
                'timestamp' => now()->format('H:i'),
                'link' => route('admin.medicines.index'),
                'link_text' => 'Cek Stok Obat',
            ]);
        }

        // J. Recent System Activity Feed from AuditLog
        $recentAuditLogs = AuditLog::with('user')
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'today',
            'newRegistrationsToday',
            'outpatientToday',
            'emergencyToday',
            'activeInpatient',
            'totalPatientsToday',
            'totalBeds',
            'occupiedBeds',
            'availableBeds',
            'reservedBeds',
            'maintenanceBeds',
            'occupancyRate',
            'admissionsToday',
            'dischargesToday',
            'plannedDischarge',
            'surgeriesToday',
            'surgeriesInProgress',
            'surgeriesCompletedToday',
            'wards',
            'todaysSurgeries',
            'operatingRooms',
            'orConflicts',
            'doctorVisitsToday',
            'recentDoctorVisits',
            'patientFlow',
            'alerts',
            'recentAuditLogs'
        ));
    }
}
