<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\OperatingRoom;
use App\Models\Surgery;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OperatingRoomController extends Controller
{
    public function index(): View
    {
        $rooms = OperatingRoom::withCount([
            'surgeries as scheduled_count' => fn($q) => $q->whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY, Surgery::STATUS_IN_PROGRESS]),
        ])->get();

        $activeSurgeries = Surgery::with(['patient', 'doctor.user', 'operatingRoom'])
            ->whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY, Surgery::STATUS_IN_PROGRESS, Surgery::STATUS_RECOVERY])
            ->orderBy('scheduled_start_time')
            ->get();

        return view('admin.operating-rooms.index', compact('rooms', 'activeSurgeries'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:operating_rooms,code'],
            'room_type' => ['required', 'in:GENERAL,MAJOR,MINOR,EMERGENCY,CARDIAC,ORTHOPEDIC'],
            'location' => ['nullable', 'string', 'max:150'],
            'equipment_notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = (bool) ($request->is_active ?? true);

        $room = OperatingRoom::create($validated);

        AuditLog::record('OPERATING_ROOM_CREATED', $room, null, $validated, Auth::id());

        return back()->with('success', "Kamar Operasi {$room->name} ({$room->code}) berhasil ditambahkan.");
    }

    public function update(Request $request, OperatingRoom $operatingRoom): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', 'unique:operating_rooms,code,' . $operatingRoom->id],
            'room_type' => ['required', 'in:GENERAL,MAJOR,MINOR,EMERGENCY,CARDIAC,ORTHOPEDIC'],
            'location' => ['nullable', 'string', 'max:150'],
            'equipment_notes' => ['nullable', 'string'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = (bool) ($request->is_active ?? true);

        $old = $operatingRoom->toArray();
        $operatingRoom->update($validated);

        AuditLog::record('OPERATING_ROOM_UPDATED', $operatingRoom, $old, $validated, Auth::id());

        return back()->with('success', "Kamar Operasi {$operatingRoom->name} berhasil diperbarui.");
    }

    public function destroy(OperatingRoom $operatingRoom): RedirectResponse
    {
        $hasActive = $operatingRoom->surgeries()
            ->whereIn('status', [Surgery::STATUS_SCHEDULED, Surgery::STATUS_READY, Surgery::STATUS_IN_PROGRESS])
            ->exists();

        if ($hasActive) {
            return back()->withErrors(['delete' => "Kamar Operasi {$operatingRoom->name} sedang digunakan atau memiliki jadwal operasi aktif."]);
        }

        $name = $operatingRoom->name;
        $operatingRoom->delete();

        return back()->with('success', "Kamar Operasi {$name} berhasil dihapus.");
    }
}
