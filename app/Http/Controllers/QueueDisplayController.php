<?php

namespace App\Http\Controllers;

use App\Models\Clinic;
use App\Models\Queue;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class QueueDisplayController extends Controller
{
    public function index(): View
    {
        $today = Carbon::today();
        $clinics = Clinic::where('is_active', true)->with('doctors')->orderBy('sort_order')->get();
        $hospitalName = Setting::get('hospital_name', 'NEOS HOSPITAL');

        return view('public.queue-display', compact('clinics', 'today', 'hospitalName'));
    }

    public function getActiveQueues(): JsonResponse
    {
        $today = Carbon::today();

        $clinics = Clinic::where('is_active', true)->orderBy('sort_order')->get()->map(function ($clinic) use ($today) {
            $currentQueue = Queue::where('clinic_id', $clinic->id)
                ->whereDate('queue_date', $today)
                ->whereIn('status', [Queue::STATUS_CALLED, Queue::STATUS_SERVING])
                ->with(['doctor', 'appointment.patient.user'])
                ->latest('called_at')
                ->first();

            $waitingCount = Queue::where('clinic_id', $clinic->id)
                ->whereDate('queue_date', $today)
                ->where('status', Queue::STATUS_WAITING)
                ->count();

            $nextQueue = Queue::where('clinic_id', $clinic->id)
                ->whereDate('queue_date', $today)
                ->where('status', Queue::STATUS_WAITING)
                ->orderBy('sequence')
                ->first();

            $patientName = null;
            if ($currentQueue?->appointment?->patient?->user?->name) {
                $raw = $currentQueue->appointment->patient->user->name;
                $parts = explode(' ', $raw);
                if (count($parts) > 1) {
                    $patientName = $parts[0] . ' ' . substr($parts[1], 0, 1) . '***';
                } else {
                    $patientName = substr($raw, 0, 3) . '***';
                }
            }

            return [
                'id' => $clinic->id,
                'name' => $clinic->name,
                'code' => $clinic->code,
                'location' => $clinic->location ?? 'Lantai 1',
                'current_queue' => $currentQueue ? [
                    'id' => $currentQueue->id,
                    'number' => $currentQueue->queue_number,
                    'patient_name' => $patientName,
                    'doctor_name' => $currentQueue->doctor?->full_name ?? 'Dokter Jaga',
                    'called_at' => $currentQueue->called_at?->format('H:i:s'),
                    'called_timestamp' => $currentQueue->called_at?->timestamp,
                ] : null,
                'waiting_count' => $waitingCount,
                'next_number' => $nextQueue?->queue_number ?? '-',
            ];
        });

        // Check if there is an urgent call in the last 12 seconds
        $recentlyCalled = Queue::whereDate('queue_date', $today)
            ->whereIn('status', [Queue::STATUS_CALLED])
            ->where('called_at', '>=', now()->subSeconds(15))
            ->with(['clinic', 'doctor'])
            ->latest('called_at')
            ->first();

        $announcement = null;
        if ($recentlyCalled) {
            $announcement = [
                'queue_id' => $recentlyCalled->id,
                'queue_number' => $recentlyCalled->queue_number,
                'clinic_name' => $recentlyCalled->clinic?->name ?? 'Poliklinik',
                'location' => $recentlyCalled->clinic?->location ?? 'Ruang Pemeriksaan',
                'called_at' => $recentlyCalled->called_at?->format('H:i:s'),
                'spoken_text' => "Nomor antrean " . implode(' ', str_split($recentlyCalled->queue_number)) . ", silakan menuju ke " . ($recentlyCalled->clinic?->name ?? 'Poliklinik'),
            ];
        }

        return response()->json([
            'status' => 'success',
            'server_time' => now()->format('H:i:s'),
            'server_date' => now()->translatedFormat('l, d F Y'),
            'clinics' => $clinics,
            'announcement' => $announcement,
        ]);
    }
}
