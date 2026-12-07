<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterPatientRequest;
use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        AuditLog::record('USER_LOGIN', $user, null, ['ip' => $request->ip()], $user->id);

        return $this->redirectForRole($user);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(RegisterPatientRequest $request): RedirectResponse
    {
        $user = DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => User::ROLE_PATIENT, // Public registration is ALWAYS PATIENT
                'phone' => $request->phone,
            ]);

            $patientNumber = Patient::generatePatientNumber();

            Patient::create([
                'user_id' => $user->id,
                'patient_number' => $patientNumber,
                'nik' => $request->nik,
                'full_name' => $request->name,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'blood_type' => $request->blood_type,
                'address' => $request->address,
                'phone' => $request->phone,
                'whatsapp' => $request->whatsapp,
                'emergency_contact_name' => $request->emergency_contact_name,
                'emergency_contact_phone' => $request->emergency_contact_phone,
                'emergency_contact_relation' => $request->emergency_contact_relation,
                'allergy_notes' => $request->allergy_notes,
            ]);

            AuditLog::record('PATIENT_REGISTERED', $user, null, [
                'patient_number' => $patientNumber,
                'nik' => $request->nik,
            ], $user->id);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('patient.dashboard')->with('success', "Pendaftaran berhasil! Nomor Rekam Medis Anda adalah {$user->patient->patient_number}.");
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = Auth::user();
        if ($user) {
            AuditLog::record('USER_LOGOUT', $user, null, null, $user->id);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('info', 'Anda telah berhasil keluar dari sistem.');
    }

    private function redirectForRole(User $user): RedirectResponse
    {
        return match ($user->role) {
            User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_DOCTOR => redirect()->route('doctor.dashboard'),
            User::ROLE_NURSE => redirect()->route('staff.nurse.index'),
            User::ROLE_REGISTRATION => redirect()->route('staff.registration.index'),
            User::ROLE_PHARMACY => redirect()->route('staff.pharmacy.index'),
            User::ROLE_LABORATORY => redirect()->route('staff.laboratory.index'),
            User::ROLE_RADIOLOGY => redirect()->route('staff.radiology.index'),
            User::ROLE_CASHIER => redirect()->route('staff.cashier.index'),
            default => redirect()->route('patient.dashboard'),
        };
    }
}
