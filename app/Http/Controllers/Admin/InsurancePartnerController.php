<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\InsurancePartner;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class InsurancePartnerController extends Controller
{
    public function index(Request $request): View
    {
        $query = InsurancePartner::orderBy('sort_order')->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('claim_system', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $partners = $query->paginate(12)->withQueryString();

        return view('admin.partners.index', compact('partners'));
    }

    public function create(): View
    {
        return view('admin.partners.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:BPJS,ASURANSI,KORPORASI'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'claim_system' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'max:25600'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('partners', 'public');
        }

        $partner = InsurancePartner::create([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'contact_number' => $validated['contact_number'] ?? null,
            'claim_system' => $validated['claim_system'],
            'description' => $validated['description'] ?? null,
            'website' => $validated['website'] ?? null,
            'logo' => $logoPath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditLog::record('PARTNER_CREATED', $partner, null, ['name' => $partner->name], Auth::id());

        return redirect()->route('admin.partners.index')->with('success', "Mitra asuransi {$partner->name} berhasil ditambahkan.");
    }

    public function edit(InsurancePartner $partner): View
    {
        return view('admin.partners.edit', compact('partner'));
    }

    public function update(Request $request, InsurancePartner $partner): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'type' => ['required', 'in:BPJS,ASURANSI,KORPORASI'],
            'contact_number' => ['nullable', 'string', 'max:50'],
            'claim_system' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'logo' => ['nullable', 'image', 'max:25600'],
            'is_active' => ['nullable', 'boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $old = $partner->toArray();
        $logoPath = $partner->logo;

        if ($request->hasFile('logo')) {
            if ($logoPath && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('partners', 'public');
        }

        $partner->update([
            'name' => $validated['name'],
            'type' => $validated['type'],
            'contact_number' => $validated['contact_number'] ?? null,
            'claim_system' => $validated['claim_system'],
            'description' => $validated['description'] ?? null,
            'website' => $validated['website'] ?? null,
            'logo' => $logoPath,
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        AuditLog::record('PARTNER_UPDATED', $partner, $old, $validated, Auth::id());

        return redirect()->route('admin.partners.index')->with('success', "Mitra asuransi {$partner->name} berhasil diperbarui.");
    }

    public function destroy(InsurancePartner $partner): RedirectResponse
    {
        if ($partner->logo && Storage::disk('public')->exists($partner->logo)) {
            Storage::disk('public')->delete($partner->logo);
        }

        $name = $partner->name;
        $partner->delete();

        AuditLog::record('PARTNER_DELETED', null, ['name' => $name], null, Auth::id());

        return redirect()->route('admin.partners.index')->with('success', "Mitra asuransi {$name} berhasil dihapus.");
    }
}
