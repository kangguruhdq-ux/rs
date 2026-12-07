<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\HeroSlide;
use App\Models\HospitalFacility;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class WebSettingController extends Controller
{
    public function index(Request $request): View
    {
        $settings = Setting::all()->pluck('value', 'key')->all();
        $heroSlides = HeroSlide::orderBy('sort_order')->get();
        $facilities = HospitalFacility::orderBy('sort_order')->get();
        $activeTab = $request->input('tab', 'hero');

        return view('admin.web-settings.index', compact('settings', 'heroSlides', 'facilities', 'activeTab'));
    }

    public function update(Request $request): RedirectResponse
    {
        $rules = [
            // Branding & General
            'hospital_name' => ['required', 'string', 'max:150'],
            'hospital_tagline' => ['nullable', 'string', 'max:255'],
            'hospital_description' => ['nullable', 'string'],
            'primary_color' => ['required', 'string', 'regex:/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})$/'],
            'default_consultation_fee' => ['required', 'numeric', 'min:0'],

            // Contact & Emergency
            'hospital_address' => ['required', 'string'],
            'hospital_phone' => ['required', 'string', 'max:30'],
            'hospital_whatsapp' => ['nullable', 'string', 'max:30'],
            'hospital_email' => ['required', 'email'],
            'emergency_phone' => ['required', 'string', 'max:30'],
            'emergency_whatsapp' => ['nullable', 'string', 'max:30'],
            'emergency_location_note' => ['nullable', 'string'],
            'google_maps_url' => ['nullable', 'url'],

            // Profile, Sejarah, & Jam Besuk
            'hospital_history' => ['nullable', 'string'],
            'hospital_vision' => ['nullable', 'string'],
            'hospital_mission' => ['nullable', 'string'],
            'visiting_hours_info' => ['nullable', 'string'],
            'hospital_director_name' => ['nullable', 'string', 'max:150'],
            'hospital_director_title' => ['nullable', 'string', 'max:150'],
            'hospital_director_quote' => ['nullable', 'string'],

            // Hero Slides Text
            'hero_slide_1_tag' => ['nullable', 'string', 'max:100'],
            'hero_slide_1_title' => ['nullable', 'string', 'max:150'],
            'hero_slide_1_description' => ['nullable', 'string'],

            'hero_slide_2_tag' => ['nullable', 'string', 'max:100'],
            'hero_slide_2_title' => ['nullable', 'string', 'max:150'],
            'hero_slide_2_description' => ['nullable', 'string'],

            'hero_slide_3_tag' => ['nullable', 'string', 'max:100'],
            'hero_slide_3_title' => ['nullable', 'string', 'max:150'],
            'hero_slide_3_description' => ['nullable', 'string'],

            'hero_slide_4_tag' => ['nullable', 'string', 'max:100'],
            'hero_slide_4_title' => ['nullable', 'string', 'max:150'],
            'hero_slide_4_description' => ['nullable', 'string'],

            // Images with generous 25MB limit to support high-res photos
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:25600'],
            'favicon' => ['nullable', 'image', 'mimes:png,jpg,jpeg,ico,webp,svg', 'max:10240'],
            'exterior_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'history_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'director_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],

            'hero_slide_1_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'hero_slide_2_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'hero_slide_3_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'hero_slide_4_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],

            'emergency_hero_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'emergency_facility_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'cardiology_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
            'stroke_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:25600'],
        ];

        $messages = [
            'logo.max' => 'Ukuran file logo maksimal adalah 25 MB.',
            'logo.image' => 'File logo harus berupa gambar yang valid (PNG, JPG, WEBP, SVG).',
            'favicon.max' => 'Ukuran file favicon maksimal adalah 10 MB.',
            'exterior_image.max' => 'Ukuran foto gedung eksterior maksimal adalah 25 MB.',
            'history_image.max' => 'Ukuran foto sejarah rumah sakit maksimal adalah 25 MB.',
            'director_image.max' => 'Ukuran foto direktur maksimal adalah 25 MB.',
            'hero_slide_1_image.max' => 'Ukuran foto Slide 1 maksimal adalah 25 MB.',
            'hero_slide_2_image.max' => 'Ukuran foto Slide 2 maksimal adalah 25 MB.',
            'hero_slide_3_image.max' => 'Ukuran foto Slide 3 maksimal adalah 25 MB.',
            'hero_slide_4_image.max' => 'Ukuran foto Slide 4 maksimal adalah 25 MB.',
            'emergency_hero_image.max' => 'Ukuran foto IGD maksimal adalah 25 MB.',
            'emergency_facility_image.max' => 'Ukuran foto observasi IGD maksimal adalah 25 MB.',
            'cardiology_image.max' => 'Ukuran foto layanan kardiologi maksimal adalah 25 MB.',
            'stroke_image.max' => 'Ukuran foto layanan stroke maksimal adalah 25 MB.',
            'hospital_email.email' => 'Format alamat email rumah sakit tidak valid.',
            'primary_color.regex' => 'Format kode warna harus heksadesimal yang valid (contoh: #0d9488).',
        ];

        $validated = $request->validate($rules, $messages);

        // Helper to process image uploads
        $imageFields = [
            'logo' => 'hospital_logo',
            'favicon' => 'hospital_favicon',
            'exterior_image' => 'hospital_exterior_image',
            'history_image' => 'hospital_history_image',
            'director_image' => 'hospital_director_image',
            'hero_slide_1_image' => 'hero_slide_1_image',
            'hero_slide_2_image' => 'hero_slide_2_image',
            'hero_slide_3_image' => 'hero_slide_3_image',
            'hero_slide_4_image' => 'hero_slide_4_image',
            'emergency_hero_image' => 'emergency_hero_image',
            'emergency_facility_image' => 'emergency_facility_image',
            'cardiology_image' => 'cardiology_image',
            'stroke_image' => 'stroke_image',
        ];

        foreach ($imageFields as $fileInput => $settingKey) {
            if ($request->hasFile($fileInput)) {
                $oldPath = Setting::get($settingKey);
                $newPath = $request->file($fileInput)->store('branding', 'public');
                Setting::set($settingKey, $newPath, 'branding', 'image');

                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }
        }

        // Handle removals / reset to default for any image
        $removableImages = [
            'remove_logo' => 'hospital_logo',
            'remove_favicon' => 'hospital_favicon',
            'remove_exterior_image' => 'hospital_exterior_image',
            'remove_history_image' => 'hospital_history_image',
            'remove_director_image' => 'hospital_director_image',
            'remove_emergency_hero_image' => 'emergency_hero_image',
            'remove_emergency_facility_image' => 'emergency_facility_image',
            'remove_cardiology_image' => 'cardiology_image',
            'remove_stroke_image' => 'stroke_image',
            'remove_hero_slide_1_image' => 'hero_slide_1_image',
            'remove_hero_slide_2_image' => 'hero_slide_2_image',
            'remove_hero_slide_3_image' => 'hero_slide_3_image',
            'remove_hero_slide_4_image' => 'hero_slide_4_image',
        ];

        foreach ($removableImages as $removeKey => $settingKey) {
            if ($request->boolean($removeKey)) {
                $oldPath = Setting::get($settingKey);
                if ($oldPath && Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
                Setting::set($settingKey, '', 'branding', 'image');
            }
        }

        // Save String/Text settings
        $excludedKeys = array_merge(array_keys($imageFields), array_keys($removableImages));
        foreach ($validated as $key => $val) {
            if (! in_array($key, $excludedKeys, true) && $val !== null) {
                Setting::set($key, $val, 'general', 'string');
            }
        }

        AuditLog::record('WEB_SETTINGS_UPDATED', null, null, [
            'updated_by' => Auth::user()->username ?? 'admin',
        ], Auth::id());

        $params = $request->filled('active_tab') ? ['tab' => $request->input('active_tab')] : [];
        return redirect()->route('admin.web-settings.index', $params)->with('success', 'Seluruh foto, media visual, dan konfigurasi website berhasil diperbarui.');
    }
}
