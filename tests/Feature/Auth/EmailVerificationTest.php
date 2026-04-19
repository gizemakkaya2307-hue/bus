<?php

namespace Tests\Feature\Auth;

use App\Enums\UserStatus;
use App\Mail\EmailVerificationCodeMail;
use App\Models\EmailVerificationCode;
use App\Models\OutboxMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_otp_verification_screen_can_be_rendered(): void
    {
        $response = $this->get(route('verification.code.show', ['email' => 'test@example.com']));

        $response->assertOk();
    }

    public function test_email_can_be_verified_with_correct_otp_code(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $code = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        $response = $this->post(route('verification.code.verify'), [
            'email' => 'test@example.com',
            'code' => $code,
        ]);

        $user = User::query()->where('email', 'test@example.com')->firstOrFail()->fresh();
        $verificationCode = EmailVerificationCode::query()->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserStatus::ACTIVE, $user->status);
        $this->assertTrue($user->is_active);
        $this->assertNotNull($user->email_verified_at);
        $this->assertNotNull($user->activation_completed_at);
        $this->assertTrue($verificationCode->is_used);
        $response->assertRedirect(route('dashboard'));
        $this->assertTrue(OutboxMessage::query()->where('event_name', 'UserActivated')->exists());
    }

    public function test_used_verification_code_cannot_be_used_again(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $code = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        EmailVerificationCode::query()->firstOrFail()->update([
            'is_used' => true,
        ]);

        $response = $this->from(route('verification.code.show', ['email' => 'test@example.com']))
            ->post(route('verification.code.verify'), [
                'email' => 'test@example.com',
                'code' => $code,
            ]);

        $response->assertRedirect(route('verification.code.show', ['email' => 'test@example.com']));
        $response->assertSessionHasErrors('code');
    }

    public function test_email_is_not_verified_with_invalid_code(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response = $this->from(route('verification.code.show', ['email' => 'test@example.com']))
            ->post(route('verification.code.verify'), [
                'email' => 'test@example.com',
                'code' => '000000',
            ]);

        $this->assertGuest();
        $response->assertRedirect(route('verification.code.show', ['email' => 'test@example.com']));
        $response->assertSessionHasErrors('code');
        $this->assertSame(UserStatus::PENDING_VERIFICATION, User::query()->firstOrFail()->status);
    }

    public function test_email_is_not_verified_when_code_is_expired(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $code = null;
        Mail::assertSent(EmailVerificationCodeMail::class, function (EmailVerificationCodeMail $mail) use (&$code) {
            $code = $mail->code;

            return true;
        });

        EmailVerificationCode::query()->firstOrFail()->update([
            'expires_at' => now()->subMinute(),
        ]);

        $response = $this->from(route('verification.code.show', ['email' => 'test@example.com']))
            ->post(route('verification.code.verify'), [
                'email' => 'test@example.com',
                'code' => $code,
            ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('code');
        $this->assertTrue(EmailVerificationCode::query()->firstOrFail()->fresh()->is_used);
    }

    public function test_verification_code_can_be_resent_after_cooldown(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        EmailVerificationCode::query()->firstOrFail()->update([
            'last_sent_at' => now()->subMinutes(2),
        ]);

        $response = $this->post(route('verification.code.resend'), [
            'email' => 'test@example.com',
        ]);

        $response->assertRedirect(route('verification.code.show', ['email' => 'test@example.com']));
        Mail::assertSent(EmailVerificationCodeMail::class, 2);
        $this->assertTrue(OutboxMessage::query()->where('event_name', 'UserVerificationCodeSent')->count() >= 2);
    }

    public function test_verification_code_resend_is_rate_limited_by_cooldown(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        $response = $this->from(route('verification.code.show', ['email' => 'test@example.com']))
            ->post(route('verification.code.resend'), [
                'email' => 'test@example.com',
            ]);

        $response->assertRedirect(route('verification.code.show', ['email' => 'test@example.com']));
        $response->assertSessionHasErrors('email');
        Mail::assertSent(EmailVerificationCodeMail::class, 1);
    }

    public function test_verification_code_attempt_limit_invalidates_code(): void
    {
        Mail::fake();

        $this->post('/register', [
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '05551234567',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ]);

        foreach (range(1, 5) as $attempt) {
            $this->post(route('verification.code.verify'), [
                'email' => 'test@example.com',
                'code' => '000000',
            ]);
        }

        $verificationCode = EmailVerificationCode::query()->firstOrFail()->fresh();

        $this->assertSame(5, $verificationCode->attempt_count);
        $this->assertTrue($verificationCode->is_used);
        $this->assertTrue($verificationCode->expires_at->lte(now()));
        $this->assertSame(UserStatus::PENDING_VERIFICATION, User::query()->firstOrFail()->status);
    }
}
