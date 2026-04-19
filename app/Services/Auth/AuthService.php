<?php

namespace App\Services\Auth;

use App\DTOs\Auth\RegisterUserData;
use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Events\Auth\UserRegisteredPending;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthService
{
    public function __construct(
        private readonly EmailVerificationService $emailVerificationService,
    ) {
    }

    public function register(RegisterUserData $data): User
    {
        return DB::transaction(function () use ($data): User {
            $userRole = Role::query()->firstOrCreate(
                ['slug' => UserRole::USER->value],
                [
                    'name' => 'Kullanıcı',
                    'description' => 'Platformda bilet arayan ve satın alan son kullanıcı.',
                    'is_system' => true,
                ],
            );

            $user = User::query()->create([
                'role_id' => $userRole->id,
                'first_name' => $data->firstName,
                'last_name' => $data->lastName,
                'name' => $data->fullName(),
                'email' => Str::lower($data->email),
                'phone' => $data->phone,
                'status' => UserStatus::PENDING_VERIFICATION,
                'is_active' => false,
                'email_verified_at' => null,
                'activation_completed_at' => null,
                'password' => Hash::make($data->password),
            ]);

            event(new UserRegisteredPending($user));
            $this->emailVerificationService->issueCode($user);

            return $user->fresh();
        });
    }
}
