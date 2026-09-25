<?php

namespace Tests\Feature;

use App\Models\Backup;
use App\Models\User;
use App\Services\BackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BackupTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;
    private User $admin;
    private User $patient;
    private BackupService $backupService;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->backupService = app(BackupService::class);

        $this->superAdmin = User::create([
            'name' => 'Super Administrator',
            'username' => 'superadmin_test',
            'email' => 'superadmin@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_SUPER_ADMIN,
        ]);

        $this->admin = User::create([
            'name' => 'General Admin',
            'username' => 'admin_test',
            'email' => 'admin@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->patient = User::create([
            'name' => 'Patient Test',
            'username' => 'patient_test',
            'email' => 'patient@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
        ]);
    }

    public function test_superadmin_can_access_backup_management_page(): void
    {
        $response = $this->actingAs($this->superAdmin)->get('/superadmin/backup');
        $response->assertStatus(200);
        $response->assertSee('Cadangan Basis Data');
    }

    public function test_superadmin_can_generate_database_backup(): void
    {
        $response = $this->actingAs($this->superAdmin)->post('/superadmin/backup', [
            'notes' => 'Backup rutin sebelum pembaruan sistem',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $backup = Backup::first();
        $this->assertNotNull($backup);
        $this->assertEquals(Backup::STATUS_COMPLETED, $backup->status);
        $this->assertNotEmpty($backup->checksum);
        $this->assertGreaterThan(0, $backup->file_size);
        $this->assertEquals($this->superAdmin->id, $backup->created_by);

        // Verify file stored in private disk
        Storage::disk('local')->assertExists($backup->path);
    }

    public function test_superadmin_can_verify_backup_integrity_checksum(): void
    {
        $backup = $this->backupService->createDatabaseBackup($this->superAdmin, 'Verifikasi integritas');

        $response = $this->actingAs($this->superAdmin)->post("/superadmin/backup/{$backup->id}/verify");

        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');
    }

    public function test_superadmin_can_download_backup_archive(): void
    {
        $backup = $this->backupService->createDatabaseBackup($this->superAdmin, 'Download test');

        $response = $this->actingAs($this->superAdmin)->get("/superadmin/backup/{$backup->id}/download");

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
    }

    public function test_non_superadmin_cannot_access_backup_system(): void
    {
        // General admin attempt
        $responseAdmin = $this->actingAs($this->admin)->get('/superadmin/backup');
        $responseAdmin->assertStatus(403);

        // Patient attempt
        $responsePatient = $this->actingAs($this->patient)->get('/superadmin/backup');
        $responsePatient->assertStatus(403);
    }
}
