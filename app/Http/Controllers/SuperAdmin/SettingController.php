<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->pluck('value', 'key')->all();
        return view('superadmin.settings', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'hospital_name' => ['required', 'string', 'max:150'],
            'hospital_tagline' => ['nullable', 'string', 'max:255'],
            'hospital_description' => ['nullable', 'string'],
            'primary_color' => ['required', 'string', 'regex:/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/'],
            'hospital_address' => ['required', 'string'],
            'hospital_phone' => ['required', 'string', 'max:30'],
            'hospital_whatsapp' => ['nullable', 'string', 'max:30'],
            'hospital_email' => ['required', 'email'],
            'emergency_phone' => ['required', 'string', 'max:30'],
            'emergency_whatsapp' => ['nullable', 'string', 'max:30'],
            'emergency_location_note' => ['nullable', 'string'],
            'google_maps_url' => ['nullable', 'url'],
            'default_consultation_fee' => ['required', 'numeric', 'min:0'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ]);

        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('hospital_logo');
            $logoPath = $request->file('logo')->store('branding', 'public');
            Setting::set('hospital_logo', $logoPath, 'branding', 'image');

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        }

        foreach ($validated as $key => $val) {
            if ($key !== 'logo') {
                Setting::set($key, $val, 'general', 'string');
            }
        }

        AuditLog::record('SETTINGS_UPDATED', null, null, ['updated_by' => Auth::user()->username], Auth::id());

        return back()->with('success', 'Pengaturan branding dan identitas rumah sakit berhasil diperbarui.');
    }
}
