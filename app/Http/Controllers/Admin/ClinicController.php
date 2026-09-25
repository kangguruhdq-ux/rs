<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Clinic;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ClinicController extends Controller
{
    public function index(): View
    {
        $clinics = Clinic::withCount('doctors', 'schedules')->paginate(10);
        return view('admin.clinics.index', compact('clinics'));
    }

    public function create(): View
    {
        return view('admin.clinics.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', 'unique:clinics,code'],
            'queue_prefix' => ['required', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:100'],
            'consultation_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active', true);

        $clinic = Clinic::create($validated);

        AuditLog::record('CLINIC_CREATED', $clinic, null, ['name' => $clinic->name], Auth::id());

        return redirect()->route('admin.clinics.index')->with('success', "Poliklinik {$clinic->name} berhasil ditambahkan.");
    }

    public function edit(Clinic $clinic): View
    {
        return view('admin.clinics.edit', compact('clinic'));
    }

    public function update(Request $request, Clinic $clinic): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:20', Rule::unique('clinics', 'code')->ignore($clinic->id)],
            'queue_prefix' => ['required', 'string', 'max:10'],
            'description' => ['nullable', 'string'],
            'location' => ['nullable', 'string', 'max:100'],
            'consultation_duration' => ['required', 'integer', 'min:5', 'max:120'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->boolean('is_active');

        $old = $clinic->toArray();
        $clinic->update($validated);

        AuditLog::record('CLINIC_UPDATED', $clinic, $old, $validated, Auth::id());

        return redirect()->route('admin.clinics.index')->with('success', "Poliklinik {$clinic->name} berhasil diperbarui.");
    }

    public function destroy(Clinic $clinic): RedirectResponse
    {
        if ($clinic->appointments()->exists()) {
            return back()->withErrors(['delete' => 'Poliklinik tidak dapat dihapus karena memiliki riwayat appointment. Silakan nonaktifkan status poliklinik.']);
        }

        $clinic->delete();

        AuditLog::record('CLINIC_DELETED', null, ['name' => $clinic->name], null, Auth::id());

        return redirect()->route('admin.clinics.index')->with('success', "Poliklinik {$clinic->name} berhasil dihapus.");
    }
}
