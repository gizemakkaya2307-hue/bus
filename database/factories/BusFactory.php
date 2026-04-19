<?php

namespace Database\Factories;

use App\Enums\BusLayoutType;
use App\Models\Bus;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Bus>
 */
class BusFactory extends Factory
{
    protected $model = Bus::class;

    public function definition(): array
    {
        $layoutType = fake()->randomElement(BusLayoutType::cases());
        $rowCount = $layoutType === BusLayoutType::TWO_PLUS_ONE ? 14 : 12;

        return [
            'company_id' => Company::factory(),
            'name' => fake()->word().' '.fake()->numerify('##'),
            'code' => strtoupper(fake()->unique()->bothify('BUS-###??')),
            'layout_type' => $layoutType,
            'seat_capacity' => $layoutType->seatsPerRow() * $rowCount,
            'row_count' => $rowCount,
            'features' => ['Wi-Fi', '220V Priz'],
            'is_active' => true,
        ];
    }
}
