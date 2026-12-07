<?php

namespace Tests\Feature;

use App\Models\HeroSlide;
use App\Models\HospitalFacility;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HeroSlideAndMediaCrudTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $patientUser;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::create([
            'name' => 'Hospital Admin',
            'username' => 'admin_hero',
            'email' => 'admin.hero@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_suspended' => false,
        ]);

        $this->patientUser = User::create([
            'name' => 'Patient User',
            'username' => 'patient_user',
            'email' => 'patient@hospital.test',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
            'is_suspended' => false,
        ]);
    }

    public function test_admin_can_add_new_hero_slide_and_it_appears_on_homepage(): void
    {
        $slideImage = UploadedFile::fake()->image('radiology-hero.jpg', 1920, 1080);

        $payload = [
            'title' => 'Layanan Radiologi & MRI 3 Tesla Mutakhir',
            'tag' => 'Pusat Pencitraan Diagnostik',
            'badge' => 'Teknologi MRI & CT-Scan Terkini',
            'description' => 'Didukung perangkat MRI 3 Tesla beresolusi ultra-tinggi untuk diagnosis neurologi dan vaskular akurat.',
            'image' => $slideImage,
            'button_text' => 'Lihat Layanan Radiologi',
            'button_url' => '/facilities',
            'sort_order' => 5,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.hero-slides.store'), $payload);

        $response->assertRedirect(route('admin.web-settings.index', ['tab' => 'hero']));
        $response->assertSessionHas('success');

        // Check DB
        $slide = HeroSlide::where('title', 'Layanan Radiologi & MRI 3 Tesla Mutakhir')->first();
        $this->assertNotNull($slide);
        $this->assertEquals('Pusat Pencitraan Diagnostik', $slide->tag);
        $this->assertEquals(5, $slide->sort_order);
        $this->assertTrue($slide->is_active);
        Storage::disk('public')->assertExists($slide->image);

        // Check Homepage displays the newly added slide!
        $homeRes = $this->get(route('home'));
        $homeRes->assertStatus(200);
        $homeRes->assertSee('Layanan Radiologi & MRI 3 Tesla Mutakhir');
        $homeRes->assertSee('Pusat Pencitraan Diagnostik');
        $homeRes->assertSee($slide->image_url);
    }

    public function test_admin_can_edit_existing_hero_slide(): void
    {
        $slide = HeroSlide::create([
            'title' => 'Slide Judul Lama',
            'tag' => 'Tag Lama',
            'badge' => 'Badge Lama',
            'description' => 'Deskripsi lama slide...',
            'image' => 'hero-slides/old.jpg',
            'button_text' => 'Klik',
            'button_url' => '/link',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $newImage = UploadedFile::fake()->image('new-slide.jpg', 1920, 1080);

        $updatePayload = [
            'title' => 'Slide Judul Baru Diperbarui',
            'tag' => 'Tag Baru',
            'badge' => 'Badge Baru',
            'description' => 'Deskripsi baru yang sudah direvisi.',
            'image' => $newImage,
            'button_text' => 'Konsultasi Sekarang',
            'button_url' => '/doctors',
            'sort_order' => 2,
            'is_active' => '1',
        ];

        $response = $this->actingAs($this->admin)
            ->put(route('admin.hero-slides.update', $slide), $updatePayload);

        $response->assertRedirect(route('admin.web-settings.index', ['tab' => 'hero']));
        $response->assertSessionHas('success');

        $slide->refresh();
        $this->assertEquals('Slide Judul Baru Diperbarui', $slide->title);
        $this->assertEquals('Tag Baru', $slide->tag);
        $this->assertEquals(2, $slide->sort_order);
        Storage::disk('public')->assertExists($slide->image);
    }

    public function test_admin_can_toggle_and_delete_hero_slide(): void
    {
        $slide = HeroSlide::create([
            'title' => 'Slide Untuk Dihapus',
            'tag' => 'Temporary',
            'badge' => 'Temp Badge',
            'description' => 'Deskripsi temp',
            'image' => 'hero-slides/temp.jpg',
            'sort_order' => 99,
            'is_active' => true,
        ]);

        // 1. Toggle to Inactive
        $toggleRes = $this->actingAs($this->admin)
            ->post(route('admin.hero-slides.toggle', $slide));
        $toggleRes->assertRedirect(route('admin.web-settings.index', ['tab' => 'hero']));

        $slide->refresh();
        $this->assertFalse($slide->is_active);

        // Non-active slide is hidden from homepage
        $this->flushSession();
        $homeRes = $this->get(route('home'));
        $homeRes->assertDontSee('Slide Untuk Dihapus');

        // 2. Delete Slide
        $deleteRes = $this->actingAs($this->admin)
            ->delete(route('admin.hero-slides.destroy', $slide));
        $deleteRes->assertRedirect(route('admin.web-settings.index', ['tab' => 'hero']));

        $this->assertDatabaseMissing('hero_slides', ['id' => $slide->id]);
    }

    public function test_admin_can_manage_hospital_facility_photos_from_web_settings(): void
    {
        $facilityPhoto = UploadedFile::fake()->image('icu-room.jpg', 800, 600);

        // 1. Create Facility Photo with redirect_to=web-settings
        $createRes = $this->actingAs($this->admin)->post(route('admin.facilities.store'), [
            'name' => 'Instalasi Hemodialisa (Cuci Darah)',
            'location' => 'Gedung C Lantai 3',
            'description' => 'Unit dialisis ginjal modern dengan 16 mesin hemodialisis terkomputerisasi.',
            'sort_order' => 10,
            'is_active' => '1',
            'photo' => $facilityPhoto,
            'redirect_to' => 'web-settings',
        ]);

        $createRes->assertRedirect(route('admin.web-settings.index', ['tab' => 'special_pages']));
        $createRes->assertSessionHas('success');

        $facility = HospitalFacility::where('name', 'Instalasi Hemodialisa (Cuci Darah)')->first();
        $this->assertNotNull($facility);
        $this->assertEquals('Gedung C Lantai 3', $facility->location);
        Storage::disk('public')->assertExists($facility->photo);

        // 2. Edit Facility Photo
        $updateRes = $this->actingAs($this->admin)->put(route('admin.facilities.update', $facility), [
            'name' => 'Instalasi Hemodialisa Terpadu',
            'location' => 'Gedung C Lantai 3',
            'description' => 'Diperbarui dengan kapasitas 20 mesin.',
            'sort_order' => 10,
            'is_active' => '1',
            'redirect_to' => 'web-settings',
        ]);

        $updateRes->assertRedirect(route('admin.web-settings.index', ['tab' => 'special_pages']));

        $facility->refresh();
        $this->assertEquals('Instalasi Hemodialisa Terpadu', $facility->name);

        // 3. Delete Facility Photo
        $delRes = $this->actingAs($this->admin)->delete(route('admin.facilities.destroy', $facility), [
            'redirect_to' => 'web-settings',
        ]);

        $delRes->assertRedirect(route('admin.web-settings.index', ['tab' => 'special_pages']));
        $this->assertDatabaseMissing('hospital_facilities', ['id' => $facility->id]);
    }

    public function test_non_admin_cannot_manage_hero_slides(): void
    {
        $slide = HeroSlide::create([
            'title' => 'Protected Slide',
            'image' => 'hero-slides/prot.jpg',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $unauthRes = $this->actingAs($this->patientUser)
            ->post(route('admin.hero-slides.store'), [
                'title' => 'Hacked Slide',
                'image' => UploadedFile::fake()->image('hack.jpg'),
            ]);

        $unauthRes->assertStatus(403);
    }
}
