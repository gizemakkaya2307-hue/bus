<?php

namespace App\Http\Controllers\Auth;

use App\DTOs\Auth\RegisterUserData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\Auth\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(RegisterRequest $request, AuthService $authService): RedirectResponse
    {
        $user = $authService->register(RegisterUserData::fromArray($request->validated()));

        return redirect()
            ->route('verification.code.show', ['email' => $user->email])
            ->with('status', 'Doğrulama kodu e-posta adresinize gönderildi.');
    }
}
