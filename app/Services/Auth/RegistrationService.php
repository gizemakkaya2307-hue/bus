<?php

namespace App\Services\Auth;

use App\DTOs\Auth\RegisterUserData;
use App\Models\User;

class RegistrationService
{
    public function __construct(
        private readonly AuthService $authService,
    ) {
    }

    public function register(RegisterUserData $data): User
    {
        return $this->authService->register($data);
    }
}
