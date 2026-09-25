<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WebSettingController extends Controller
{
    public function index(): View
    {
        $settings = Setting::all()->pluck('value', 'key')->all();
        return view('admin.web-settings.index', compact('settings'));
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
            'hero_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'exterior_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
        ]);

        // Upload Logo
        if ($request->hasFile('logo')) {
            $oldLogo = Setting::get('hospital_logo');
            $logoPath = $request->file('logo')->store('branding', 'public');
            Setting::set('hospital_logo', $logoPath, 'branding', 'image');

            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
        } elseif ($request->boolean('remove_logo')) {
            $oldLogo = Setting::get('hospital_logo');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }
            Setting::set('hospital_logo', '', 'branding', 'image');
        }

        // Upload Hero Banner Image
        if ($request->hasFile('hero_image')) {
            $oldHero = Setting::get('hospital_hero_image');
            $heroPath = $request->file('hero_image')->store('branding', 'public');
            Setting::set('hospital_hero_image', $heroPath, 'branding', 'image');

            if ($oldHero && Storage::disk('public')->exists($oldHero)) {
                Storage::disk('public')->delete($oldHero);
            }
        }

        // Upload Hospital Exterior / Building Image
        if ($request->hasFile('exterior_image')) {
            $oldExterior = Setting::get('hospital_exterior_image');
            $exteriorPath = $request->file('exterior_image')->store('branding', 'public');
            Setting::set('hospital_exterior_image', $exteriorPath, 'branding', 'image');

            if ($oldExterior && Storage::disk('public')->exists($oldExterior)) {
                Storage::disk('public')->delete($oldExterior);
            }
        }

        // Save String/Numeric settings
        $excludedKeys = ['logo', 'hero_image', 'exterior_image', 'remove_logo'];
        foreach ($validated as $key => $val) {
            if (! in_array($key, $excludedKeys, true)) {
                Setting::set($key, $val, 'general', 'string');
            }
        }

        AuditLog::record('WEB_SETTINGS_UPDATED', null, null, ['updated_by' => Auth::user()->username], Auth::id());

        return back()->with('success', 'Pengaturan website, branding, dan foto profil rumah sakit berhasil diperbarui.');
    }
}
