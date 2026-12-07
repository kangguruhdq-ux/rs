<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminWebSettingsAndLogoTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Super Administrator',
            'username' => 'superadmin_test',
            'email' => 'superadmin@test.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_suspended' => false,
        ]);
    }

    public function test_admin_can_access_web_settings_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.web-settings.index'));

        $response->assertStatus(200);
        $response->assertSee('Manajemen Website');
        $response->assertSee('Foto Slider Hero (4 Slide)');
        $response->assertSee('Foto Fasilitas');
        $response->assertSee('Logo & Identitas RS', false);
    }

    public function test_admin_can_update_logo_and_it_reflects_on_all_pages(): void
    {
        $file = UploadedFile::fake()->image('custom-hospital-logo.png', 300, 300);

        $payload = [
            'hospital_name' => 'RS KENCANA MEDIKA UTAMA',
            'hospital_tagline' => 'Solusi Sehat Keluarga',
            'hospital_description' => 'Rumah sakit unggulan terpercaya dengan standar internasional.',
            'primary_color' => '#0d9488',
            'default_consultation_fee' => 150000,
            'hospital_address' => 'Jl. Kesehatan No. 88, Jakarta Pusat',
            'hospital_phone' => '(021) 777-8899',
            'hospital_email' => 'info@kencanamedika.com',
            'emergency_phone' => '(021) 777-9911',
            'logo' => $file,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.web-settings.update'), $payload);

        $response->assertRedirect(route('admin.web-settings.index'));
        $response->assertSessionHas('success');

        // Check database
        $logoPath = Setting::get('hospital_logo');
        $this->assertNotEmpty($logoPath);
        Storage::disk('public')->assertExists($logoPath);

        $logoUrl = Setting::getLogoUrl();
        $this->assertNotNull($logoUrl);

        // 1. Check Public Layout: Header and Footer both display the logo
        $publicRes = $this->get(route('home'));
        $publicRes->assertStatus(200);
        $publicRes->assertSee($logoUrl);
        $publicRes->assertSee('RS KENCANA MEDIKA UTAMA');

        // 2. Check Portal Layout: Sidebar displays the logo
        $portalRes = $this->actingAs($this->admin)->get(route('admin.web-settings.index'));
        $portalRes->assertStatus(200);
        $portalRes->assertSee($logoUrl);

        // 3. Check Queue Display Screen: Displays the logo
        $queueRes = $this->get('/display/queues');
        $queueRes->assertStatus(200);
        $queueRes->assertSee($logoUrl);
        $queueRes->assertSee('RS KENCANA MEDIKA UTAMA');
    }

    public function test_admin_can_upload_custom_hero_and_specialized_facility_photos(): void
    {
        $hero1 = UploadedFile::fake()->image('hero1.jpg', 1920, 1080);
        $cardio = UploadedFile::fake()->image('cardio.jpg', 1200, 800);
        $stroke = UploadedFile::fake()->image('stroke.jpg', 1200, 800);
        $emergencyHero = UploadedFile::fake()->image('igd.jpg', 1200, 800);
        $director = UploadedFile::fake()->image('director.jpg', 800, 800);

        $payload = [
            'hospital_name' => 'NEOS HOSPITAL',
            'primary_color' => '#0d9488',
            'default_consultation_fee' => 150000,
            'hospital_address' => 'Jl. Sudirman 100',
            'hospital_phone' => '0215550119',
            'hospital_email' => 'kontak@neoshospital.com',
            'emergency_phone' => '0215550911',
            'hero_slide_1_image' => $hero1,
            'cardiology_image' => $cardio,
            'stroke_image' => $stroke,
            'emergency_hero_image' => $emergencyHero,
            'director_image' => $director,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.web-settings.update'), $payload);
        $response->assertRedirect(route('admin.web-settings.index'));
        $response->assertSessionHas('success');

        // Check public pages reflect the images
        $homeRes = $this->get(route('home'));
        $homeRes->assertStatus(200);
        $homeRes->assertSee(Setting::resolveImageUrl(Setting::get('hero_slide_1_image')));

        $emergencyRes = $this->get(route('emergency'));
        $emergencyRes->assertStatus(200);
        $emergencyRes->assertSee(Setting::getEmergencyHeroImageUrl());

        $excellenceRes = $this->get(route('public.excellence'));
        $excellenceRes->assertStatus(200);
        $excellenceRes->assertSee(Setting::getCardiologyImageUrl());
        $excellenceRes->assertSee(Setting::getStrokeImageUrl());

        $historyRes = $this->get(route('public.history'));
        $historyRes->assertStatus(200);
        $historyRes->assertSee(Setting::getDirectorImageUrl());
    }

    public function test_admin_can_remove_uploaded_logo(): void
    {
        Setting::set('hospital_logo', 'branding/test-logo.png', 'branding', 'image');

        $payload = [
            'hospital_name' => 'NEOS HOSPITAL',
            'primary_color' => '#0d9488',
            'default_consultation_fee' => 150000,
            'hospital_address' => 'Jl. Sudirman 100',
            'hospital_phone' => '0215550119',
            'hospital_email' => 'kontak@neoshospital.com',
            'emergency_phone' => '0215550911',
            'remove_logo' => '1',
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.web-settings.update'), $payload);
        $response->assertRedirect(route('admin.web-settings.index'));

        $this->assertEquals('', Setting::get('hospital_logo'));
        $this->assertNull(Setting::getLogoUrl());
    }

    public function test_admin_can_upload_and_change_history_page_photo(): void
    {
        $historyFile = UploadedFile::fake()->image('gedung-sejarah-lama.jpg', 1600, 900);

        $payload = [
            'hospital_name' => 'NEOS HOSPITAL',
            'primary_color' => '#0d9488',
            'default_consultation_fee' => 150000,
            'hospital_address' => 'Jl. Sudirman 100',
            'hospital_phone' => '0215550119',
            'hospital_email' => 'kontak@neoshospital.com',
            'emergency_phone' => '0215550911',
            'history_image' => $historyFile,
        ];

        $response = $this->actingAs($this->admin)->post(route('admin.web-settings.update'), $payload);
        $response->assertRedirect(route('admin.web-settings.index'));

        $this->assertNotEmpty(Setting::get('hospital_history_image'));
        Storage::disk('public')->assertExists(Setting::get('hospital_history_image'));

        // Check history page renders the uploaded image
        $historyRes = $this->get(route('public.history'));
        $historyRes->assertStatus(200);
        $historyRes->assertSee(Setting::getHistoryImageUrl());

        // Now test resetting the history image back to default
        $resetPayload = [
            'hospital_name' => 'NEOS HOSPITAL',
            'primary_color' => '#0d9488',
            'default_consultation_fee' => 150000,
            'hospital_address' => 'Jl. Sudirman 100',
            'hospital_phone' => '0215550119',
            'hospital_email' => 'kontak@neoshospital.com',
            'emergency_phone' => '0215550911',
            'remove_history_image' => '1',
        ];

        $resetRes = $this->actingAs($this->admin)->post(route('admin.web-settings.update'), $resetPayload);
        $resetRes->assertRedirect(route('admin.web-settings.index'));
        $this->assertEquals('', Setting::get('hospital_history_image'));
    }
}
