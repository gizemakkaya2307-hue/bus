<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $cities = [
            ['name' => 'İstanbul', 'plate_code' => 34, 'is_popular' => true],
            ['name' => 'Ankara', 'plate_code' => 6, 'is_popular' => true],
            ['name' => 'İzmir', 'plate_code' => 35, 'is_popular' => true],
            ['name' => 'Bursa', 'plate_code' => 16, 'is_popular' => true],
            ['name' => 'Kütahya', 'plate_code' => 43, 'is_popular' => false],
            ['name' => 'Eskişehir', 'plate_code' => 26, 'is_popular' => true],
            ['name' => 'Antalya', 'plate_code' => 7, 'is_popular' => true],
            ['name' => 'Konya', 'plate_code' => 42, 'is_popular' => true],
            ['name' => 'Adana', 'plate_code' => 1, 'is_popular' => true],
            ['name' => 'Gaziantep', 'plate_code' => 27, 'is_popular' => true],
            ['name' => 'Samsun', 'plate_code' => 55, 'is_popular' => true],
            ['name' => 'Trabzon', 'plate_code' => 61, 'is_popular' => true],
            ['name' => 'Kayseri', 'plate_code' => 38, 'is_popular' => true],
            ['name' => 'Muğla', 'plate_code' => 48, 'is_popular' => true],
            ['name' => 'Aydın', 'plate_code' => 9, 'is_popular' => false],
            ['name' => 'Balıkesir', 'plate_code' => 10, 'is_popular' => false],
            ['name' => 'Denizli', 'plate_code' => 20, 'is_popular' => true],
            ['name' => 'Sakarya', 'plate_code' => 54, 'is_popular' => false],
            ['name' => 'Kocaeli', 'plate_code' => 41, 'is_popular' => true],
            ['name' => 'Mersin', 'plate_code' => 33, 'is_popular' => true],
            ['name' => 'Diyarbakır', 'plate_code' => 21, 'is_popular' => true],
            ['name' => 'Erzurum', 'plate_code' => 25, 'is_popular' => false],
            ['name' => 'Van', 'plate_code' => 65, 'is_popular' => false],
            ['name' => 'Sivas', 'plate_code' => 58, 'is_popular' => false],
            ['name' => 'Çanakkale', 'plate_code' => 17, 'is_popular' => false],
        ];

        foreach ($cities as $city) {
            City::query()->updateOrCreate(
                ['name' => $city['name']],
                [
                    'slug' => Str::slug($city['name']),
                    'plate_code' => $city['plate_code'],
                    'is_popular' => $city['is_popular'],
                ],
            );
        }
    }
}
