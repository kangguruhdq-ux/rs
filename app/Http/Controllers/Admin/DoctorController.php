<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Clinic;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorController extends Controller
{
    public function index(Request $request): View
    {
        $query = Doctor::with(['clinic', 'user', 'schedules']);

        if ($search = $request->input('search')) {
            $query->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('specialization', 'LIKE', "%{$search}%");
        }

        $doctors = $query->paginate(10)->withQueryString();

        return view('admin.doctors.index', compact('doctors'));
    }

    public function create(): View
    {
        $clinics = Clinic::where('is_active', true)->get();
        return view('admin.doctors.create', compact('clinics'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'username' => ['required', 'string', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['required', 'string', 'max:25'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'specialization' => ['required', 'string', 'max:100'],
            'license_number' => ['required', 'string', 'unique:doctors,license_number'],
            'education' => ['nullable', 'string', 'max:255'],
            'motto' => ['nullable', 'string', 'max:255'],
            'schedule_note' => ['nullable', 'string'],
            'biography' => ['nullable', 'string'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,ON_LEAVE'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:25600'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('doctors', 'public');
        }

        DB::transaction(function () use ($validated, $photoPath) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_DOCTOR,
                'phone' => $validated['phone'],
                'email_verified_at' => now(),
            ]);

            $doctorNumber = Doctor::generateDoctorNumber();

            $doctor = Doctor::create([
                'user_id' => $user->id,
                'clinic_id' => $validated['clinic_id'],
                'doctor_number' => $doctorNumber,
                'full_name' => $validated['name'],
                'specialization' => $validated['specialization'],
                'license_number' => $validated['license_number'],
                'education' => $validated['education'] ?? null,
                'motto' => $validated['motto'] ?? null,
                'schedule_note' => $validated['schedule_note'] ?? null,
                'biography' => $validated['biography'] ?? null,
                'photo' => $photoPath,
                'status' => $validated['status'],
            ]);

            AuditLog::record('DOCTOR_CREATED', $doctor, null, ['name' => $doctor->full_name], Auth::id());
        });

        return redirect()->route('admin.doctors.index')->with('success', 'Data dokter dan foto profil berhasil disimpan.');
    }

    public function edit(Doctor $doctor): View
    {
        $doctor->load(['user', 'clinic']);
        $clinics = Clinic::where('is_active', true)->get();

        return view('admin.doctors.edit', compact('doctor', 'clinics'));
    }

    public function update(Request $request, Doctor $doctor): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($doctor->user_id)],
            'phone' => ['required', 'string', 'max:25'],
            'clinic_id' => ['required', 'exists:clinics,id'],
            'specialization' => ['required', 'string', 'max:100'],
            'license_number' => ['required', 'string', Rule::unique('doctors', 'license_number')->ignore($doctor->id)],
            'education' => ['nullable', 'string', 'max:255'],
            'motto' => ['nullable', 'string', 'max:255'],
            'schedule_note' => ['nullable', 'string'],
            'biography' => ['nullable', 'string'],
            'status' => ['required', 'in:ACTIVE,INACTIVE,ON_LEAVE'],
            'password' => ['nullable', 'string', 'min:8'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:25600'],
        ]);

        $photoPath = $doctor->photo;
        if ($request->hasFile('photo')) {
            if ($doctor->photo && Storage::disk('public')->exists($doctor->photo)) {
                Storage::disk('public')->delete($doctor->photo);
            }
            $photoPath = $request->file('photo')->store('doctors', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($doctor->photo && Storage::disk('public')->exists($doctor->photo)) {
                Storage::disk('public')->delete($doctor->photo);
            }
            $photoPath = null;
        }

        DB::transaction(function () use ($validated, $doctor, $photoPath) {
            $userUpdates = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
            ];

            if (! empty($validated['password'])) {
                $userUpdates['password'] = Hash::make($validated['password']);
            }

            $doctor->user->update($userUpdates);

            $doctor->update([
                'clinic_id' => $validated['clinic_id'],
                'full_name' => $validated['name'],
                'specialization' => $validated['specialization'],
                'license_number' => $validated['license_number'],
                'education' => $validated['education'] ?? null,
                'motto' => $validated['motto'] ?? null,
                'schedule_note' => $validated['schedule_note'] ?? null,
                'biography' => $validated['biography'] ?? null,
                'photo' => $photoPath,
                'status' => $validated['status'],
            ]);

            AuditLog::record('DOCTOR_UPDATED', $doctor, null, ['name' => $doctor->full_name], Auth::id());
        });

        return redirect()->route('admin.doctors.index')->with('success', "Data dokter {$doctor->full_name} berhasil diperbarui.");
    }

    public function destroy(Doctor $doctor): RedirectResponse
    {
        $name = $doctor->full_name;

        if ($doctor->appointments()->exists() || $doctor->medicalRecords()->exists()) {
            $doctor->update(['status' => 'INACTIVE']);
            AuditLog::record('DOCTOR_DEACTIVATED', $doctor, ['status' => 'ACTIVE'], ['status' => 'INACTIVE'], Auth::id());
            return back()->with('success', "Dokter {$name} memiliki riwayat rekam medis/kunjungan, akun dinonaktifkan secara aman (INACTIVE).");
        }

        DB::transaction(function () use ($doctor, $name) {
            $user = $doctor->user;
            if ($doctor->photo && Storage::disk('public')->exists($doctor->photo)) {
                Storage::disk('public')->delete($doctor->photo);
            }
            $doctor->schedules()->delete();
            $doctor->delete();
            if ($user) {
                $user->delete();
            }
            AuditLog::record('DOCTOR_DELETED', null, ['name' => $name], null, Auth::id());
        });

        return redirect()->route('admin.doctors.index')->with('success', "Data dokter {$name} berhasil dihapus dari sistem.");
    }
}
