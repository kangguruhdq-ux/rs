<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('username', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        if ($status = $request->input('status')) {
            if ($status === 'ACTIVE') {
                $query->where('is_suspended', false);
            } elseif ($status === 'SUSPENDED') {
                $query->where('is_suspended', true);
            }
        }

        $users = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => User::count(),
            'active' => User::where('is_suspended', false)->count(),
            'suspended' => User::where('is_suspended', true)->count(),
            'staff' => User::whereIn('role', [
                User::ROLE_ADMIN,
                User::ROLE_SUPER_ADMIN,
                User::ROLE_DOCTOR,
                User::ROLE_NURSE,
                User::ROLE_PHARMACY,
                User::ROLE_LABORATORY,
                User::ROLE_RADIOLOGY,
                User::ROLE_CASHIER,
                User::ROLE_REGISTRATION,
            ])->count(),
        ];

        return view('admin.users.index', compact('users', 'stats'));
    }

    public function create(): View
    {
        $roles = [
            User::ROLE_ADMIN => 'Administrator Sistem',
            User::ROLE_SUPER_ADMIN => 'Super Administrator (Full Akses)',
            User::ROLE_DOCTOR => 'Dokter Pemeriksa',
            User::ROLE_NURSE => 'Perawat / Rawat Inap',
            User::ROLE_PHARMACY => 'Apoteker / Farmasi',
            User::ROLE_LABORATORY => 'Petugas Laboratorium',
            User::ROLE_RADIOLOGY => 'Petugas Radiologi & Imaging',
            User::ROLE_CASHIER => 'Petugas Kasir & Pembayaran',
            User::ROLE_REGISTRATION => 'Petugas Pendaftaran & Loket',
            User::ROLE_PATIENT => 'Pasien Publik',
        ];

        return view('admin.users.create', compact('roles'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:SUPER_ADMIN,ADMIN,DOCTOR,NURSE,PHARMACY,LABORATORY,RADIOLOGY,CASHIER,REGISTRATION,PATIENT'],
            'password' => ['required', 'string', 'min:8'],
            'is_suspended' => ['nullable', 'boolean'],
            'suspension_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $actor = Auth::user();
        $isSuspended = $request->boolean('is_suspended', false);

        DB::transaction(function () use ($validated, $isSuspended, $actor) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => strtolower($validated['username']),
                'email' => strtolower($validated['email']),
                'phone' => $validated['phone'] ?? null,
                'role' => $validated['role'],
                'password' => Hash::make($validated['password']),
                'is_suspended' => $isSuspended,
                'suspension_reason' => $isSuspended ? ($validated['suspension_reason'] ?? 'Ditangguhkan oleh administrator.') : null,
                'suspended_at' => $isSuspended ? now() : null,
                'suspended_by' => $isSuspended ? $actor->id : null,
            ]);

            AuditLog::record('USER_CREATED', $user, null, [
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role,
                'is_suspended' => $user->is_suspended,
            ], $actor->id);
        });

        return redirect()->route('admin.users.index')->with('success', "Akun pengguna {$validated['name']} ({$validated['username']}) berhasil didaftarkan.");
    }

    public function edit(User $user): View
    {
        $roles = [
            User::ROLE_ADMIN => 'Administrator Sistem',
            User::ROLE_SUPER_ADMIN => 'Super Administrator (Full Akses)',
            User::ROLE_DOCTOR => 'Dokter Pemeriksa',
            User::ROLE_NURSE => 'Perawat / Rawat Inap',
            User::ROLE_PHARMACY => 'Apoteker / Farmasi',
            User::ROLE_LABORATORY => 'Petugas Laboratorium',
            User::ROLE_RADIOLOGY => 'Petugas Radiologi & Imaging',
            User::ROLE_CASHIER => 'Petugas Kasir & Pembayaran',
            User::ROLE_REGISTRATION => 'Petugas Pendaftaran & Loket',
            User::ROLE_PATIENT => 'Pasien Publik',
        ];

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:SUPER_ADMIN,ADMIN,DOCTOR,NURSE,PHARMACY,LABORATORY,RADIOLOGY,CASHIER,REGISTRATION,PATIENT'],
            'password' => ['nullable', 'string', 'min:8'],
            'is_suspended' => ['nullable', 'boolean'],
            'suspension_reason' => ['nullable', 'string', 'max:255'],
        ]);

        $actor = Auth::user();

        // Protect last active super admin
        if ($user->isSuperAdmin() && $validated['role'] !== User::ROLE_SUPER_ADMIN) {
            $superAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->count();
            if ($superAdminCount <= 1) {
                return back()->withErrors(['role' => 'Peran Super Administrator terakhir tidak dapat diubah.']);
            }
        }

        $newSuspended = $request->boolean('is_suspended', false);
        if ($user->isSuperAdmin() && $newSuspended && ! $user->is_suspended) {
            $superAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->where('is_suspended', false)->count();
            if ($superAdminCount <= 1) {
                return back()->withErrors(['is_suspended' => 'Super Administrator aktif terakhir tidak dapat ditangguhkan.']);
            }
        }

        $oldData = [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'is_suspended' => $user->is_suspended,
        ];

        $updateData = [
            'name' => $validated['name'],
            'username' => strtolower($validated['username']),
            'email' => strtolower($validated['email']),
            'phone' => $validated['phone'] ?? null,
            'role' => $validated['role'],
            'is_suspended' => $newSuspended,
        ];

        if (! empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        if ($newSuspended && ! $user->is_suspended) {
            $updateData['suspension_reason'] = $validated['suspension_reason'] ?? 'Ditangguhkan oleh administrator.';
            $updateData['suspended_at'] = now();
            $updateData['suspended_by'] = $actor->id;
        } elseif (! $newSuspended && $user->is_suspended) {
            $updateData['suspension_reason'] = null;
            $updateData['suspended_at'] = null;
            $updateData['suspended_by'] = null;
        }

        $user->update($updateData);

        AuditLog::record('USER_UPDATED', $user, $oldData, [
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'role' => $user->role,
            'phone' => $user->phone,
            'is_suspended' => $user->is_suspended,
        ], $actor->id);

        return redirect()->route('admin.users.index')->with('success', "Data pengguna {$user->name} ({$user->username}) berhasil diperbarui.");
    }

    public function toggleSuspension(Request $request, User $user): RedirectResponse
    {
        // Protect last Super Admin from being suspended
        if ($user->isSuperAdmin()) {
            $superAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->where('is_suspended', false)->count();
            if ($superAdminCount <= 1 && ! $user->is_suspended) {
                return back()->withErrors(['suspend' => 'Super Admin terakhir tidak dapat ditangguhkan.']);
            }
        }

        $actor = Auth::user();

        if ($user->is_suspended) {
            $user->update([
                'is_suspended' => false,
                'suspension_reason' => null,
                'suspended_at' => null,
                'suspended_by' => null,
            ]);

            AuditLog::record('USER_UNSUSPENDED', $user, ['is_suspended' => true], ['is_suspended' => false], $actor->id);

            return back()->with('success', "Akun {$user->username} berhasil diaktifkan kembali.");
        } else {
            $reason = $request->input('reason', 'Pelanggaran keamanan atau kebijakan sistem.');

            $user->update([
                'is_suspended' => true,
                'suspension_reason' => $reason,
                'suspended_at' => now(),
                'suspended_by' => $actor->id,
            ]);

            AuditLog::record('USER_SUSPENDED', $user, ['is_suspended' => false], ['is_suspended' => true, 'reason' => $reason], $actor->id);

            return back()->with('success', "Akun {$user->username} telah ditangguhkan.");
        }
    }

    public function destroy(User $user): RedirectResponse
    {
        $actor = Auth::user();

        if ($user->id === $actor->id) {
            return back()->withErrors(['delete' => 'Anda tidak dapat menghapus akun Anda sendiri.']);
        }

        if ($user->isSuperAdmin()) {
            $superAdminCount = User::where('role', User::ROLE_SUPER_ADMIN)->count();
            if ($superAdminCount <= 1) {
                return back()->withErrors(['delete' => 'Super Administrator terakhir tidak dapat dihapus.']);
            }
        }

        $username = $user->username;
        $name = $user->name;

        DB::transaction(function () use ($user, $username, $name, $actor) {
            if ($user->patient) {
                $user->patient->delete();
            }
            if ($user->doctor) {
                $user->doctor->schedules()->delete();
                $user->doctor->delete();
            }
            if ($user->staff) {
                $user->staff->delete();
            }
            $user->delete();
            AuditLog::record('USER_DELETED', null, ['username' => $username, 'name' => $name], null, $actor->id);
        });

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$name} ({$username}) berhasil dihapus.");
    }
}
