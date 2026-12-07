<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use App\Models\OperatingRoom;
use App\Models\Surgery;
use App\Models\User;
use App\Services\SurgeryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SurgeryScheduleController extends Controller
{
    public function __construct(protected SurgeryService $surgeryService) {}

    public function index(Request $request): View
    {
        $query = Surgery::with(['patient', 'doctor.user', 'operatingRoom', 'anesthesiologist.user'])
            ->latest('proposed_date');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('room_id')) {
            $query->where('operating_room_id', $request->room_id);
        }

        if ($request->filled('date')) {
            $query->whereDate('proposed_date', $request->date);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('surgery_number', 'LIKE', "%{$search}%")
                  ->orWhere('procedure_name', 'LIKE', "%{$search}%")
                  ->orWhereHas('patient', fn($p) => $p->where('full_name', 'LIKE', "%{$search}%"));
            });
        }

        $surgeries = $query->paginate(15)->withQueryString();
        $operatingRooms = OperatingRoom::where('is_active', true)->get();

        return view('admin.surgeries.index', compact('surgeries', 'operatingRooms'));
    }

    public function show(Surgery $surgery): View
    {
        $surgery->load([
            'patient',
            'doctor.user',
            'anesthesiologist.user',
            'operatingRoom',
            'teamMembers.user',
            'preop',
            'consent',
            'record',
            'recovery',
            'admission.bed.room.ward',
        ]);

        $operatingRooms = OperatingRoom::where('is_active', true)->get();
        $doctors = Doctor::where('status', 'ACTIVE')->with('user')->get();
        $staffUsers = User::whereIn('role', [User::ROLE_DOCTOR, User::ROLE_NURSE])->orderBy('name')->get();

        return view('admin.surgeries.show', compact('surgery', 'operatingRooms', 'doctors', 'staffUsers'));
    }

    public function schedule(Request $request, Surgery $surgery): RedirectResponse
    {
        $validated = $request->validate([
            'operating_room_id' => ['required', 'exists:operating_rooms,id'],
            'scheduled_start_time' => ['required', 'date'],
            'scheduled_end_time' => ['required', 'date', 'after:scheduled_start_time'],
            'estimated_duration_minutes' => ['nullable', 'integer', 'min:15'],
            'anesthesiologist_id' => ['nullable', 'exists:doctors,id'],
            'team_members' => ['nullable', 'array'],
            'team_members.*.user_id' => ['required_with:team_members.*.role', 'exists:users,id'],
            'team_members.*.role' => ['required_with:team_members.*.user_id', 'string'],
        ]);

        try {
            $this->surgeryService->scheduleSurgery($surgery, $validated, Auth::user());
            return back()->with('success', "Operasi {$surgery->surgery_number} berhasil dijadwalkan di Kamar Operasi tanpa konflik jadwal.");
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors(['schedule' => $e->getMessage()]);
        }
    }
}
