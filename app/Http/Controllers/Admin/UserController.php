<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($role = $request->input('role')) {
            $query->where('role', $role);
        }

        $users = $query->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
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

        \Illuminate\Support\Facades\DB::transaction(function () use ($user, $username, $name, $actor) {
            if ($user->patient) {
                $user->patient->delete();
            }
            if ($user->doctor) {
                $user->doctor->schedules()->delete();
                $user->doctor->delete();
            }
            $user->delete();
            AuditLog::record('USER_DELETED', null, ['username' => $username, 'name' => $name], null, $actor->id);
        });

        return redirect()->route('admin.users.index')->with('success', "Pengguna {$name} ({$username}) berhasil dihapus.");
    }
}
