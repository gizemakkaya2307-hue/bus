<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            CitySeeder::class,
            CompanySeeder::class,
            BusSeeder::class,
            TripSeeder::class,
            DemoAccountSeeder::class,
            DemoBookingSeeder::class,
        ]);
    }
}
