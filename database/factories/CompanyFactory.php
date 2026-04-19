<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'description' => fake()->sentence(12),
            'rating' => fake()->randomFloat(1, 3.8, 4.9),
            'theme_color' => fake()->hexColor(),
            'service_badges' => ['Wi-Fi', 'USB'],
            'is_active' => true,
        ];
    }
}
