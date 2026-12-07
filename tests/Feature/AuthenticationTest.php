<?php

namespace Tests\Feature;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
    }

    public function test_register_page_is_accessible(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Pasien Baru');
    }

    public function test_patient_can_register_successfully_with_medical_record_generated(): void
    {
        $payload = [
            'name' => 'Ahmad Dahlan',
            'username' => 'ahmaddahlan',
            'email' => 'ahmad@example.com',
            'phone' => '081234567890',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'nik' => '3201012345670001',
            'date_of_birth' => '1995-05-15',
            'gender' => 'L',
            'blood_type' => 'O',
            'address' => 'Jl. Kesehatan No. 10 Jakarta',
            'terms' => '1',
        ];

        $response = $this->post('/register', $payload);

        $response->assertRedirect('/patient/dashboard');
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'ahmad@example.com',
            'username' => 'ahmaddahlan',
            'role' => User::ROLE_PATIENT,
        ]);

        $this->assertDatabaseHas('patients', [
            'nik' => '3201012345670001',
            'full_name' => 'Ahmad Dahlan',
        ]);

        $patient = Patient::where('nik', '3201012345670001')->first();
        $this->assertNotNull($patient);
        $this->assertMatchesRegularExpression('/^RM-\d{4}-\d{6}$/', $patient->patient_number);
    }

    public function test_user_can_login_with_valid_credentials_and_redirects_by_role(): void
    {
        $rolesWithRedirects = [
            User::ROLE_PATIENT => '/patient/dashboard',
            User::ROLE_DOCTOR => '/doctor/dashboard',
            User::ROLE_NURSE => '/staff/nurse',
            User::ROLE_REGISTRATION => '/staff/registration',
            User::ROLE_PHARMACY => '/staff/pharmacy',
            User::ROLE_LABORATORY => '/staff/laboratory',
            User::ROLE_RADIOLOGY => '/staff/radiology',
            User::ROLE_CASHIER => '/staff/cashier',
            User::ROLE_ADMIN => '/admin',
            User::ROLE_SUPER_ADMIN => '/admin',
        ];

        foreach ($rolesWithRedirects as $role => $expectedRedirect) {
            $user = User::create([
                'name' => "User {$role}",
                'username' => strtolower($role) . '_test',
                'email' => strtolower($role) . '@example.com',
                'password' => Hash::make('Secret123!'),
                'role' => $role,
            ]);

            $response = $this->post('/login', [
                'login' => $user->email,
                'password' => 'Secret123!',
            ]);

            $response->assertRedirect($expectedRedirect);
            $this->assertAuthenticatedAs($user);

            $this->post('/logout');
            $this->assertGuest();
        }
    }

    public function test_user_can_login_with_custom_domain_or_role_alias(): void
    {
        $radUser = User::create([
            'name' => 'Radiologi Staf',
            'username' => 'staff.radiology',
            'email' => 'radiology@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_RADIOLOGY,
        ]);

        $cashierUser = User::create([
            'name' => 'Kasir Staf',
            'username' => 'staff.cashier',
            'email' => 'cashier@neoshospital.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_CASHIER,
        ]);

        // Login using hospital.test email variant
        $response = $this->post('/login', [
            'login' => 'staff.radiology@hospital.test',
            'password' => 'Password123!',
        ]);
        $response->assertRedirect('/staff/radiology');
        $this->assertAuthenticatedAs($radUser);
        $this->post('/logout');

        // Login cashier using hospital.test email variant
        $response = $this->post('/login', [
            'login' => 'staff.cashier@hospital.test',
            'password' => 'Password123!',
        ]);
        $response->assertRedirect('/staff/cashier');
        $this->assertAuthenticatedAs($cashierUser);
        $this->post('/logout');
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'username' => 'testuser',
            'email' => 'test@example.com',
            'password' => Hash::make('ValidPassword123!'),
            'role' => User::ROLE_PATIENT,
        ]);

        $response = $this->from('/login')->post('/login', [
            'login' => 'test@example.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_login_rate_limiting_locks_out_after_5_failed_attempts(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'login' => 'rate_limited@example.com',
                'password' => 'WrongPassword!',
            ]);
        }

        // 6th attempt should be locked out
        $response = $this->post('/login', [
            'login' => 'rate_limited@example.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_suspended_user_is_blocked_from_protected_routes(): void
    {
        $user = User::create([
            'name' => 'Suspended Patient',
            'username' => 'suspended_user',
            'email' => 'suspended@example.com',
            'password' => Hash::make('Password123!'),
            'role' => User::ROLE_PATIENT,
            'is_suspended' => true,
            'suspension_reason' => 'Pelanggaran ketentuan pembayaran.',
        ]);

        $response = $this->actingAs($user)->get('/patient/dashboard');

        // Middleware logs out suspended user and redirects to login with error
        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }
}
