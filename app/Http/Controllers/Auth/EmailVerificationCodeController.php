<?php

namespace App\Http\Controllers\Auth;

use App\DTOs\Auth\VerifyEmailCodeData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResendEmailCodeRequest;
use App\Http\Requests\Auth\VerifyEmailCodeRequest;
use App\Models\EmailVerificationCode;
use App\Models\User;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EmailVerificationCodeController extends Controller
{
    public function create(Request $request): View
    {
        $email = $request->query('email', old('email', session('verification_email')));

        $latestCode = null;
        if ($email) {
            $latestCode = DB::transaction(function () use ($email) {
                return User::query()
                    ->where('email', $email)
                    ->where('status', 'pending_verification')
                    ->with(['emailVerificationCodes' => function ($query) {
                        $query->where('is_used', false)
                              ->where('expires_at', '>', now())
                              ->latest('created_at');
                    }])
                    ->first()?->emailVerificationCodes?->first();
            });
        }

        return view('auth.verify-registration', [
            'email' => $email,
            'expires_at' => $latestCode?->expires_at,
        ]);
    }

    public function store(VerifyEmailCodeRequest $request, EmailVerificationService $emailVerificationService): RedirectResponse
    {
        $user = $emailVerificationService->verify(VerifyEmailCodeData::fromArray($request->validated()));

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('status', 'E-posta adresiniz başarıyla doğrulandı.');
    }

    public function resend(ResendEmailCodeRequest $request, EmailVerificationService $emailVerificationService): RedirectResponse
    {
        $emailVerificationService->resend($request->validated('email'));

        return redirect()
            ->route('verification.code.show', ['email' => $request->validated('email')])
            ->with('status', 'Doğrulama kodu e-posta adresinize gönderildi.');
    }
}
