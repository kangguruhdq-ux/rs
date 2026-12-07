<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\AuditLog;
use App\Models\Bed;
use App\Models\Room;
use App\Models\Ward;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InpatientController extends Controller
{
    public function index(): View
    {
        $wards = Ward::with(['rooms.beds.admissions' => fn($q) => $q->where('status', Admission::STATUS_ACTIVE)->with('patient')])->get();
        $allRooms = Room::with('ward')->orderBy('room_number')->get();
        $activeAdmissions = Admission::where('status', Admission::STATUS_ACTIVE)->with(['patient', 'doctor', 'bed.room.ward'])->latest('admission_date')->get();

        $stats = [
            'total_beds' => Bed::count(),
            'available_beds' => Bed::where('status', Bed::STATUS_AVAILABLE)->count(),
            'occupied_beds' => Bed::where('status', Bed::STATUS_OCCUPIED)->count(),
            'maintenance_beds' => Bed::where('status', Bed::STATUS_MAINTENANCE)->count(),
            'total_rooms' => Room::count(),
            'total_wards' => Ward::count(),
        ];

        return view('admin.inpatient.index', compact('wards', 'allRooms', 'activeAdmissions', 'stats'));
    }

    // --- KAMAR (ROOM) CRUD ---

    public function storeRoom(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ward_id' => ['required', 'exists:wards,id'],
            'room_number' => ['required', 'string', 'max:50', Rule::unique('rooms')->where('ward_id', $request->input('ward_id'))],
            'room_class' => ['required', 'in:VVIP,VIP,KELAS_1,KELAS_2,KELAS_3,ICU'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
        ]);

        $room = Room::create($validated);

        AuditLog::record('ROOM_CREATED', $room, null, [
            'room_number' => $room->room_number,
            'ward_id' => $room->ward_id,
            'room_class' => $room->room_class,
            'price_per_day' => $room->price_per_day,
        ], Auth::id());

        return back()->with('success', "Kamar {$room->room_number} ({$room->room_class}) berhasil ditambahkan.");
    }

    public function updateRoom(Request $request, Room $room): RedirectResponse
    {
        $validated = $request->validate([
            'ward_id' => ['required', 'exists:wards,id'],
            'room_number' => ['required', 'string', 'max:50', Rule::unique('rooms')->where('ward_id', $request->input('ward_id'))->ignore($room->id)],
            'room_class' => ['required', 'in:VVIP,VIP,KELAS_1,KELAS_2,KELAS_3,ICU'],
            'price_per_day' => ['required', 'numeric', 'min:0'],
        ]);

        $old = $room->toArray();
        $room->update($validated);

        AuditLog::record('ROOM_UPDATED', $room, $old, $validated, Auth::id());

        return back()->with('success', "Kamar {$room->room_number} berhasil diperbarui.");
    }

    public function destroyRoom(Room $room): RedirectResponse
    {
        $occupiedBed = $room->beds()->where('status', Bed::STATUS_OCCUPIED)->first();
        if ($occupiedBed) {
            return back()->withErrors(['room' => "Tidak dapat menghapus Kamar {$room->room_number} karena Bed {$occupiedBed->bed_number} sedang ditempati pasien rawat inap."]);
        }

        $roomNumber = $room->room_number;
        $room->beds()->delete();
        $room->delete();

        AuditLog::record('ROOM_DELETED', null, ['room_number' => $roomNumber], null, Auth::id());

        return back()->with('success', "Kamar {$roomNumber} beserta seluruh bed di dalamnya berhasil dihapus.");
    }

    // --- WARD QUICK CREATE ---

    public function storeWard(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:wards,name'],
            'gender_policy' => ['required', 'in:ALL,MALE,FEMALE'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $ward = Ward::create($validated);

        AuditLog::record('WARD_CREATED', $ward, null, ['name' => $ward->name], Auth::id());

        return back()->with('success', "Bangsal {$ward->name} berhasil ditambahkan.");
    }

    // --- TEMPAT TIDUR (BED) CRUD ---

    public function storeBed(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'bed_number' => ['required', 'string', 'max:50'],
            'status' => ['nullable', 'in:AVAILABLE,MAINTENANCE,RESERVED'],
        ]);

        $exists = Bed::where('room_id', $validated['room_id'])->where('bed_number', $validated['bed_number'])->exists();
        if ($exists) {
            return back()->withErrors(['bed' => 'Nomor bed sudah ada di kamar ini.']);
        }

        $bed = Bed::create([
            'room_id' => $validated['room_id'],
            'bed_number' => $validated['bed_number'],
            'status' => $validated['status'] ?? Bed::STATUS_AVAILABLE,
        ]);

        AuditLog::record('BED_CREATED', $bed, null, [
            'bed_number' => $bed->bed_number,
            'room_id' => $bed->room_id,
        ], Auth::id());

        return back()->with('success', "Tempat tidur Bed {$bed->bed_number} berhasil ditambahkan.");
    }

    public function updateBed(Request $request, Bed $bed): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'bed_number' => ['required', 'string', 'max:50', Rule::unique('beds')->where('room_id', $request->input('room_id'))->ignore($bed->id)],
            'status' => ['required', 'in:AVAILABLE,OCCUPIED,MAINTENANCE,RESERVED'],
        ]);

        if ($bed->status === Bed::STATUS_OCCUPIED && $validated['status'] !== Bed::STATUS_OCCUPIED) {
            return back()->withErrors(['bed' => 'Tempat tidur sedang ditempati pasien. Pulangkan pasien terlebih dahulu untuk mengubah status.']);
        }

        if ($bed->status === Bed::STATUS_OCCUPIED && (int)$validated['room_id'] !== (int)$bed->room_id) {
            return back()->withErrors(['bed' => 'Tidak dapat memindahkan bed yang sedang aktif ditempati pasien. Lakukan transfer rawat inap melalui modul Keperawatan.']);
        }

        $old = $bed->toArray();
        $bed->update($validated);

        AuditLog::record('BED_UPDATED', $bed, $old, $validated, Auth::id());

        return back()->with('success', "Data Bed {$bed->bed_number} berhasil diperbarui.");
    }

    public function updateBedStatus(Request $request, Bed $bed): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:AVAILABLE,MAINTENANCE,RESERVED'],
        ]);

        if ($bed->status === Bed::STATUS_OCCUPIED) {
            return back()->withErrors(['bed' => 'Tempat tidur sedang ditempati pasien. Pulangkan pasien terlebih dahulu.']);
        }

        $oldStatus = $bed->status;
        $bed->update($validated);

        AuditLog::record('BED_STATUS_CHANGED', $bed, ['status' => $oldStatus], ['status' => $bed->status], Auth::id());

        return back()->with('success', "Status Bed {$bed->bed_number} berhasil diubah ke {$bed->status}.");
    }

    public function destroyBed(Bed $bed): RedirectResponse
    {
        if ($bed->status === Bed::STATUS_OCCUPIED) {
            return back()->withErrors(['bed' => 'Bed sedang ditempati pasien aktif dan tidak dapat dihapus.']);
        }

        $bedNumber = $bed->bed_number;
        $bed->delete();

        AuditLog::record('BED_DELETED', null, ['bed_number' => $bedNumber], null, Auth::id());

        return back()->with('success', "Tempat tidur Bed {$bedNumber} berhasil dihapus.");
    }
}
