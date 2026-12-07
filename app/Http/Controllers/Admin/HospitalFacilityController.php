<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HospitalFacility;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HospitalFacilityController extends Controller
{
    public function index(Request $request): View
    {
        $query = HospitalFacility::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('location', 'LIKE', "%{$search}%");
        }

        $facilities = $query->orderBy('sort_order')->paginate(12)->withQueryString();

        return view('admin.facilities.index', compact('facilities'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:25600'],
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('facilities', 'public');
        }

        $facility = HospitalFacility::create([
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            'photo' => $photoPath,
        ]);

        AuditLog::record('FACILITY_CREATED', $facility, null, ['name' => $facility->name], Auth::id());

        if ($request->input('redirect_to') === 'web-settings') {
            return redirect()->route('admin.web-settings.index', ['tab' => 'special_pages'])->with('success', "Fasilitas {$facility->name} berhasil ditambahkan.");
        }

        return redirect()->route('admin.facilities.index')->with('success', "Fasilitas {$facility->name} berhasil ditambahkan.");
    }

    public function edit(HospitalFacility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, HospitalFacility $facility): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:25600'],
        ]);

        $photoPath = $facility->photo;
        if ($request->hasFile('photo')) {
            if ($facility->photo && Storage::disk('public')->exists($facility->photo)) {
                Storage::disk('public')->delete($facility->photo);
            }
            $photoPath = $request->file('photo')->store('facilities', 'public');
        } elseif ($request->boolean('remove_photo')) {
            if ($facility->photo && Storage::disk('public')->exists($facility->photo)) {
                Storage::disk('public')->delete($facility->photo);
            }
            $photoPath = null;
        }

        $facility->update([
            'name' => $validated['name'],
            'location' => $validated['location'] ?? null,
            'description' => $validated['description'] ?? null,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
            'photo' => $photoPath,
        ]);

        AuditLog::record('FACILITY_UPDATED', $facility, null, ['name' => $facility->name], Auth::id());

        if ($request->input('redirect_to') === 'web-settings') {
            return redirect()->route('admin.web-settings.index', ['tab' => 'special_pages'])->with('success', "Fasilitas {$facility->name} berhasil diperbarui.");
        }

        return redirect()->route('admin.facilities.index')->with('success', "Fasilitas {$facility->name} berhasil diperbarui.");
    }

    public function destroy(Request $request, HospitalFacility $facility): RedirectResponse
    {
        $name = $facility->name;
        if ($facility->photo && Storage::disk('public')->exists($facility->photo)) {
            Storage::disk('public')->delete($facility->photo);
        }

        $facility->delete();

        AuditLog::record('FACILITY_DELETED', null, null, ['name' => $name], Auth::id());

        if ($request->input('redirect_to') === 'web-settings') {
            return redirect()->route('admin.web-settings.index', ['tab' => 'special_pages'])->with('success', "Fasilitas {$name} berhasil dihapus.");
        }

        return redirect()->route('admin.facilities.index')->with('success', "Fasilitas {$name} berhasil dihapus.");
    }
}
