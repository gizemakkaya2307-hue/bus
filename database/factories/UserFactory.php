<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\UserStatus;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $firstName = fake()->firstName();
        $lastName = fake()->lastName();

        return [
            'role_id' => fn () => $this->resolveRoleId(UserRole::USER),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'name' => trim($firstName.' '.$lastName),
            'email' => fake()->unique()->safeEmail(),
            'phone' => '05'.fake()->numerify('#########'),
            'status' => UserStatus::ACTIVE,
            'is_active' => true,
            'email_verified_at' => now(),
            'activation_completed_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn () => [
            'status' => UserStatus::PENDING_VERIFICATION,
            'is_active' => false,
            'email_verified_at' => null,
            'activation_completed_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role_id' => $this->resolveRoleId(UserRole::ADMIN),
        ]);
    }

    private function resolveRoleId(UserRole $role): int
    {
        return Role::query()->firstOrCreate(
            ['slug' => $role->value],
            [
                'name' => $role === UserRole::ADMIN ? 'Admin' : 'Kullanıcı',
                'description' => $role === UserRole::ADMIN
                    ? 'Yönetim paneline erişebilen sistem yöneticisi.'
                    : 'Platformda bilet arayan ve satın alan son kullanıcı.',
                'is_system' => true,
            ],
        )->id;
    }
}
