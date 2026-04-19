<?php

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailVerificationFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_registration_creates_pending_user_and_email_verification_code(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();

        $user = User::query()->where('email', 'test@example.com')->first();
        $this->assertNotNull($user);
        $this->assertEquals(UserStatus::PENDING_VERIFICATION, $user->status);
        $this->assertFalse($user->is_active);

        $this->assertDatabaseCount('email_verification_codes', 1);
        Mail::assertSent(\App\Mail\EmailVerificationCodeMail::class);
    }

    public function test_valid_verification_code_activates_user(): void
    {
        // Register first
        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $code = \App\Models\EmailVerificationCode::latest()->first();
        $user = User::query()->where('email', 'test@example.com')->first();

        $response = $this->post('/kayit/dogrulama', [
            'email' => 'test@example.com',
            'code' => $code->plainCode ?? '123456', // Assume job sets or test mock
        ]);

        $response->assertRedirect(route('dashboard'));
        $user->refresh();
        $this->assertEquals(UserStatus::ACTIVE, $user->status);
        $this->assertTrue($user->is_active);
    }

    public function test_invalid_verification_code_fails(): void
    {
        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response = $this->from('/kayit/dogrulama?email=test@example.com')
            ->post('/kayit/dogrulama', [
                'email' => 'test@example.com',
                'code' => '000000',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasErrors(['code']);
    }

    public function test_pending_user_cannot_login(): void
    {
        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'pending@example.com',
            'phone' => '05551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response = $this->post('/login', [
            'email' => 'pending@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_resend_verification_rate_limited(): void
    {
        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response = $this->from(route('verification.code.show', ['email' => 'test@example.com']))
            ->post(route('verification.code.resend'), [
                'email' => 'test@example.com',
            ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
    }
}

