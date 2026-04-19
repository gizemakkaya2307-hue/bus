<?php

namespace Database\Seeders;

use App\Models\Bus;
use App\Models\City;
use App\Models\Company;
use App\Models\Trip;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $cities = City::query()->get()->keyBy('name');
        $companies = Company::query()->get()->keyBy('slug');
        $buses = Bus::query()->with('company')->get()->groupBy('company.slug');

        $templates = [
            ['company_slugs' => ['anadolu-seyahat', 'metroline'], 'origin' => 'İstanbul', 'destination' => 'Ankara', 'duration' => 390, 'price' => 749, 'times' => ['07:00', '22:30']],
            ['company_slugs' => ['varan-express', 'ege-vip'], 'origin' => 'İstanbul', 'destination' => 'İzmir', 'duration' => 480, 'price' => 899, 'times' => ['09:00', '23:00']],
            ['company_slugs' => ['pamuk-travel', 'varan-express'], 'origin' => 'İstanbul', 'destination' => 'Antalya', 'duration' => 720, 'price' => 1099, 'times' => ['08:30', '21:45']],
            ['company_slugs' => ['ic-anadolu-turizm', 'guven-turizm'], 'origin' => 'Ankara', 'destination' => 'Eskişehir', 'duration' => 195, 'price' => 399, 'times' => ['07:15', '17:45']],
            ['company_slugs' => ['ic-anadolu-turizm', 'anadolu-seyahat'], 'origin' => 'Ankara', 'destination' => 'Konya', 'duration' => 260, 'price' => 489, 'times' => ['08:00', '18:30']],
            ['company_slugs' => ['ege-vip', 'pamuk-travel'], 'origin' => 'İzmir', 'destination' => 'Aydın', 'duration' => 90, 'price' => 249, 'times' => ['10:00', '16:00']],
            ['company_slugs' => ['uludag-seyahat', 'guven-turizm'], 'origin' => 'Bursa', 'destination' => 'İstanbul', 'duration' => 150, 'price' => 299, 'times' => ['06:45', '19:00']],
            ['company_slugs' => ['pamuk-travel', 'ic-anadolu-turizm'], 'origin' => 'Antalya', 'destination' => 'Konya', 'duration' => 300, 'price' => 549, 'times' => ['09:30', '22:00']],
            ['company_slugs' => ['kamilim-tur', 'guven-turizm'], 'origin' => 'Adana', 'destination' => 'Gaziantep', 'duration' => 220, 'price' => 429, 'times' => ['11:00', '20:15']],
            ['company_slugs' => ['karadeniz-jet', 'metroline'], 'origin' => 'Samsun', 'destination' => 'Trabzon', 'duration' => 330, 'price' => 569, 'times' => ['07:30', '21:00']],
            ['company_slugs' => ['kamilim-tur', 'guven-turizm'], 'origin' => 'Diyarbakır', 'destination' => 'Erzurum', 'duration' => 360, 'price' => 649, 'times' => ['08:15', '19:15']],
            ['company_slugs' => ['ege-vip', 'pamuk-travel'], 'origin' => 'Muğla', 'destination' => 'Denizli', 'duration' => 150, 'price' => 329, 'times' => ['09:45', '17:00']],
        ];

        Trip::query()->delete();

        foreach (range(0, 9) as $dayOffset) {
            foreach ($templates as $templateIndex => $template) {
                foreach ($template['times'] as $timeIndex => $time) {
                    $companySlug = $template['company_slugs'][($dayOffset + $timeIndex) % count($template['company_slugs'])];
                    $company = $companies->get($companySlug);
                    $bus = optional($buses->get($companySlug))->values()->get(($dayOffset + $templateIndex + $timeIndex) % max(optional($buses->get($companySlug))->count(), 1));

                    if (!$company || !$bus) {
                        continue;
                    }

                    $departure = Carbon::today()->addDays($dayOffset + 1)->setTimeFromTimeString($time);
                    $arrival = (clone $departure)->addMinutes($template['duration']);

                    Trip::query()->create([
                        'company_id' => $company->id,
                        'bus_id' => $bus->id,
                        'origin_city_id' => $cities->get($template['origin'])->id,
                        'destination_city_id' => $cities->get($template['destination'])->id,
                        'departure_at' => $departure,
                        'arrival_at' => $arrival,
                        'duration_minutes' => $template['duration'],
                        'price' => $template['price'] + (($dayOffset % 3) * 25),
                        'status' => 'active',
                        'boarding_point' => $template['origin'].' Şehirlerarası Otobüs Terminali',
                        'dropping_point' => $template['destination'].' Otogarı',
                    ]);
                }
            }
        }
    }
}
