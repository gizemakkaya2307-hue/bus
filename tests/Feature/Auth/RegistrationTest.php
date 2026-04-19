<?php

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Mail\EmailVerificationCodeMail;
use App\Models\OutboxMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_register_as_pending_and_are_redirected_to_otp_verification(): void
    {
        Mail::fake();

        $response = $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $user = User::query()->first();

        $this->assertGuest();
        $this->assertNotNull($user);
        $this->assertSame(UserStatus::PENDING_VERIFICATION, $user->status);
        $this->assertSame('Test', $user->first_name);
        $this->assertSame('User', $user->last_name);
        $this->assertFalse($user->is_active);
        $response->assertRedirect(route('verification.code.show', ['email' => 'test@example.com']));
        Mail::assertSent(EmailVerificationCodeMail::class);
        $this->assertDatabaseCount('email_verification_codes', 1);
        $this->assertTrue(OutboxMessage::query()->count() >= 2);
    }
}
