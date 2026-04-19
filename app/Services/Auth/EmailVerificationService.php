<?php

namespace App\Services\Auth;

use App\DTOs\Auth\VerifyEmailCodeData;
use App\Enums\UserStatus;
use App\Events\Auth\UserActivated;
use App\Events\Auth\UserVerificationCodeSent;
use App\Jobs\SendEmailVerificationCodeJob;
use App\Models\EmailVerificationCode;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EmailVerificationService
{
    public function issueCode(User $user, bool $isResend = false): EmailVerificationCode
    {
        if (! $user->isPendingVerification()) {
            throw ValidationException::withMessages([
                'email' => 'Bu hesap için doğrulama kodu üretilemez.',
            ]);
        }

        return DB::transaction(function () use ($user, $isResend): EmailVerificationCode {
            $now = now();

            $verificationCode = $user->emailVerificationCodes()
                ->where('is_used', false)
                ->latest()
                ->lockForUpdate()
                ->first();

            if ($verificationCode?->expires_at?->isPast()) {
                $verificationCode->update([
                    'is_used' => true,
                ]);

                $verificationCode = null;
            }

            if ($verificationCode && $isResend) {
                if ($verificationCode->last_sent_at?->gt($now->copy()->subSeconds((int) config('services.otp.resend_cooldown_seconds')))) {
                    throw ValidationException::withMessages([
                        'email' => 'Yeni doğrulama kodu istemek için lütfen biraz bekleyin.',
                    ]);
                }

                if ($verificationCode->last_sent_at?->lt($now->copy()->subHour())) {
                    $verificationCode->resend_count = 0;
                }

                if ($verificationCode->resend_count >= (int) config('services.otp.max_resend_per_hour')) {
                    throw ValidationException::withMessages([
                        'email' => 'Saatlik doğrulama kodu gönderim limitine ulaştınız.',
                    ]);
                }
            }

            $plainCode = $this->generateCode();
            $resendCount = $verificationCode && $isResend
                ? ($verificationCode->last_sent_at?->gte($now->copy()->subHour()) ? $verificationCode->resend_count + 1 : 1)
                : ($isResend ? 1 : 0);

            $attributes = [
                'email' => $user->email,
                'code_hash' => Hash::make($plainCode),
                'expires_at' => $now->copy()->addMinutes((int) config('services.otp.expires_minutes')),
                'verified_at' => null,
                'is_used' => false,
                'attempt_count' => 0,
                'resend_count' => $resendCount,
                'last_sent_at' => $now,
            ];

            if ($verificationCode) {
                $verificationCode->fill($attributes)->save();
            } else {
                $verificationCode = $user->emailVerificationCodes()->create($attributes);
            }

            event(new UserVerificationCodeSent($user, $verificationCode));
                event(new \App\Events\Auth\EmailVerificationCodeSent($user, $verificationCode));

            DB::afterCommit(function () use ($user, $plainCode, $verificationCode): void {
                SendEmailVerificationCodeJob::dispatch(
                    $user->id,
                    $plainCode,
                    $verificationCode->expires_at?->toIso8601String(),
                )->onQueue('notifications');
            });

            return $verificationCode->fresh();
        });
    }

    public function verify(VerifyEmailCodeData $data): User
    {
        return DB::transaction(function () use ($data): User {
            $email = Str::lower($data->email);

            $user = User::query()
                ->where('email', $email)
                ->lockForUpdate()
                ->first();

            if (! $user || ! $user->isPendingVerification()) {
                throw ValidationException::withMessages([
                    'email' => 'Doğrulama bekleyen bir hesap bulunamadı.',
                ]);
            }

            $verificationCode = $user->emailVerificationCodes()
                ->where('email', $email)
                ->latest()
                ->lockForUpdate()
                ->first();

            if (! $verificationCode) {
                throw ValidationException::withMessages([
                    'code' => 'Geçersiz doğrulama kodu.',
                ]);
            }

            if ($verificationCode->is_used || $verificationCode->verified_at !== null) {
                throw ValidationException::withMessages([
                    'code' => 'Bu doğrulama kodu daha önce kullanılmış. Lütfen yeni kod isteyin.',
                ]);
            }

            if ($verificationCode->expires_at?->isPast()) {
                $verificationCode->update([
                    'is_used' => true,
                ]);

                throw ValidationException::withMessages([
                    'code' => 'Kod süresi dolmuş. Lütfen yeni kod isteyin.',
                ]);
            }

            $maxAttempts = (int) config('services.otp.max_attempts');

            if ($verificationCode->attempt_count >= $maxAttempts) {
                $verificationCode->update([
                    'is_used' => true,
                    'expires_at' => now(),
                ]);

                throw ValidationException::withMessages([
                    'code' => 'Doğrulama kodu için deneme hakkınız doldu. Lütfen yeni kod isteyin.',
                ]);
            }

            if (! Hash::check($data->code, $verificationCode->code_hash)) {
                $attemptCount = $verificationCode->attempt_count + 1;
                $hasAttemptsRemaining = $attemptCount < $maxAttempts;

                $verificationCode->update([
                    'attempt_count' => $attemptCount,
                    'is_used' => ! $hasAttemptsRemaining,
                    'expires_at' => $hasAttemptsRemaining ? $verificationCode->expires_at : now(),
                ]);

                throw ValidationException::withMessages([
                    'code' => $hasAttemptsRemaining
                        ? 'Geçersiz doğrulama kodu.'
                        : 'Doğrulama kodu için deneme hakkınız doldu. Lütfen yeni kod isteyin.',
                ]);
            }

            $verifiedAt = now();

            $verificationCode->update([
                'verified_at' => $verifiedAt,
                'is_used' => true,
            ]);

            $user->update([
                'status' => UserStatus::ACTIVE,
                'email_verified_at' => $verifiedAt,
                'is_active' => true,
                'activation_completed_at' => $verifiedAt,
            ]);

            event(new UserActivated($user->fresh()));
            event(new \App\Events\Auth\EmailVerifiedSuccessfully($user->fresh()));

            return $user->fresh();
        });
    }

    public function resend(string $email): void
    {
        $user = User::query()
            ->where('email', Str::lower($email))
            ->first();

        if (! $user || ! $user->isPendingVerification()) {
            throw ValidationException::withMessages([
                'email' => 'Doğrulama bekleyen bir hesap bulunamadı.',
            ]);
        }

        $this->issueCode($user, true);
    }

    private function generateCode(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }
}
