<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PatientController extends Controller
{
    public function index(Request $request): View
    {
        $query = Patient::with('user')->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('patient_number', 'LIKE', "%{$search}%")
                  ->orWhere('nik', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        $patients = $query->paginate(15)->withQueryString();

        return view('admin.patients.index', compact('patients'));
    }

    public function show(Patient $patient): View
    {
        $patient->load([
            'user',
            'appointments.clinic',
            'appointments.doctor',
            'medicalRecords.doctor',
            'prescriptions.items.medicine',
            'invoices.payments',
            'admissions.bed.room.ward'
        ]);

        return view('admin.patients.show', compact('patient'));
    }

    public function create(): View
    {
        return view('admin.patients.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'nik' => ['required', 'string', 'size:16', 'unique:patients,nik'],
            'email' => ['required', 'email', 'unique:users,email'],
            'username' => ['required', 'string', 'alpha_dash', 'unique:users,username'],
            'password' => ['required', 'string', 'min:8'],
            'phone' => ['required', 'string', 'max:25'],
            'whatsapp' => ['nullable', 'string', 'max:25'],
            'date_of_birth' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'in:L,P'],
            'blood_type' => ['required', 'in:A,B,AB,O,UNKNOWN'],
            'address' => ['required', 'string', 'max:500'],
            'emergency_contact_name' => ['nullable', 'string', 'max:150'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:25'],
            'emergency_contact_relation' => ['nullable', 'string', 'max:50'],
            'allergy_notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => User::ROLE_PATIENT,
                'phone' => $validated['phone'],
                'email_verified_at' => now(),
            ]);

            $patientNumber = Patient::generatePatientNumber();

            $patient = Patient::create([
                'user_id' => $user->id,
                'patient_number' => $patientNumber,
                'nik' => $validated['nik'],
                'full_name' => $validated['name'],
                'date_of_birth' => $validated['date_of_birth'],
                'gender' => $validated['gender'],
                'blood_type' => $validated['blood_type'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
                'whatsapp' => $validated['whatsapp'],
                'emergency_contact_name' => $validated['emergency_contact_name'],
                'emergency_contact_phone' => $validated['emergency_contact_phone'],
                'emergency_contact_relation' => $validated['emergency_contact_relation'],
                'allergy_notes' => $validated['allergy_notes'],
            ]);

            AuditLog::record('PATIENT_CREATED_BY_ADMIN', $patient, null, ['patient_number' => $patientNumber], Auth::id());
        });

        return redirect()->route('admin.patients.index')->with('success', 'Data pasien baru berhasil didaftarkan.');
    }
}
