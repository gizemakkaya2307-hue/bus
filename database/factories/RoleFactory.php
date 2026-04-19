<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Role>
 */
class RoleFactory extends Factory
{
    protected $model = Role::class;

    public function definition(): array
    {
        $name = fake()->unique()->jobTitle();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'is_system' => true,
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'name' => 'Admin',
            'slug' => 'admin',
            'description' => 'Yönetim yetkilerine sahip kullanıcı rolü.',
        ]);
    }

    public function user(): static
    {
        return $this->state(fn () => [
            'name' => 'Kullanıcı',
            'slug' => 'user',
            'description' => 'Standart platform kullanıcısı.',
        ]);
    }
}
