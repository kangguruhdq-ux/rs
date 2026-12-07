<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BpjsAndHospitalHeroTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin BPJS Test',
            'username' => 'admin_bpjs',
            'email' => 'admin_bpjs@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
            'is_suspended' => false,
        ]);

        Clinic::create([
            'name' => 'Poli Penyakit Dalam',
            'code' => 'INT',
            'slug' => 'poli-penyakit-dalam',
            'queue_prefix' => 'B',
            'consultation_duration' => 20,
            'is_active' => true,
        ]);
    }

    public function test_homepage_renders_hospital_hero_slider_with_nurse_and_doctor_photos(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('hero-nurse.jpg');
        $response->assertSee('hero-doctors.jpg');
        $response->assertSee('hero-operation.jpg');
        $response->assertSee('hero-hospital-building.jpg');
        $response->assertSee('Perawat & Suster Siaga 24 Jam');
        $response->assertSee('Konsultasi Spesialis Paripurna');
        $response->assertSee('Peralatan Medis Mutakhir');
        $response->assertSee('IGD & Trauma Center 24 Jam');
    }

    public function test_admin_can_access_bpjs_bridging_dashboard(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.bpjs.index'));

        $response->assertStatus(200);
        $response->assertSee('Bridging BPJS Kesehatan & V-Claim');
        $response->assertSee('V-Claim Web Service');
        $response->assertSee('Antrean Online Mobile JKN');
    }

    public function test_admin_can_check_bpjs_participant_by_nik(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/bpjs?identifier=3171012345670001');

        $response->assertStatus(200);
        $response->assertSee('Data peserta BPJS ditemukan aktif');
        $response->assertSee('AKTIF');
        $response->assertSee('Salin ke Form Penerbitan SEP');
    }

    public function test_admin_can_issue_sep_vclaim(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.bpjs.sep'), [
            'no_kartu' => '0001234567890',
            'nama_peserta' => 'Budi Santoso',
            'jenis_pelayanan' => 'Rawat Jalan',
            'poli' => 'Poli Penyakit Dalam',
            'diagnosa' => 'I10 - Essential (primary) hypertension',
            'faskes_perujuk' => 'Puskesmas Gambir',
            'catatan' => 'Rujukan sah faskes tingkat 1',
        ]);

        $response->assertRedirect(route('admin.bpjs.index'));
        $response->assertSessionHas('sepResult');

        $followed = $this->actingAs($this->admin)->get(route('admin.bpjs.index'));
        $followed->assertSee('SURAT ELIGIBILITAS PESERTA (SEP)');
        $followed->assertSee('Budi Santoso');
        $followed->assertSee('Poli Penyakit Dalam');
    }

    public function test_admin_can_sync_mobile_jkn_quotas(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.bpjs.sync'));

        $response->assertRedirect(route('admin.bpjs.index'));
        $response->assertSessionHas('syncResult');

        $followed = $this->actingAs($this->admin)->get(route('admin.bpjs.index'));
        $followed->assertSee('Sinkronisasi antrean & kuota poliklinik ke Mobile JKN BPJS berhasil');
        $followed->assertSee('Poli Penyakit Dalam');
    }
}
