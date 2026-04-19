<?php

namespace Database\Seeders;

use App\Enums\BusLayoutType;
use App\Models\Bus;
use App\Models\Company;
use App\Services\SeatLayoutService;
use Illuminate\Database\Seeder;

class BusSeeder extends Seeder
{
    public function run(): void
    {
        $seatLayoutService = app(SeatLayoutService::class);
        $companies = Company::query()->get()->keyBy('slug');

        $fleet = [
            ['company' => 'anadolu-seyahat', 'name' => 'Anadolu Prime', 'code' => 'ANS-4201', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['Wi-Fi', 'USB', 'Geniş Koltuk']],
            ['company' => 'guven-turizm', 'name' => 'Güven Comfort', 'code' => 'GVT-4801', 'layout' => BusLayoutType::TWO_PLUS_TWO, 'row_count' => 12, 'features' => ['220V Priz', 'İkram']],
            ['company' => 'metroline', 'name' => 'Metroline Blue', 'code' => 'MET-4802', 'layout' => BusLayoutType::TWO_PLUS_TWO, 'row_count' => 12, 'features' => ['Wi-Fi', 'TV']],
            ['company' => 'pamuk-travel', 'name' => 'Pamuk Select', 'code' => 'PMK-4202', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['USB', 'Koltuk Ekranı']],
            ['company' => 'varan-express', 'name' => 'Varan Nightliner', 'code' => 'VRN-4203', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['Wi-Fi', 'Priz', 'Kulaklık']],
            ['company' => 'kamilim-tur', 'name' => 'Kamilim Plus', 'code' => 'KML-4804', 'layout' => BusLayoutType::TWO_PLUS_TWO, 'row_count' => 12, 'features' => ['USB', 'İkram']],
            ['company' => 'uludag-seyahat', 'name' => 'Uludağ Pearl', 'code' => 'ULD-4204', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['Wi-Fi', '220V Priz']],
            ['company' => 'ege-vip', 'name' => 'Ege Diamond', 'code' => 'EGV-4205', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['VIP Servis', 'USB']],
            ['company' => 'ic-anadolu-turizm', 'name' => 'İç Anadolu Star', 'code' => 'IAT-4805', 'layout' => BusLayoutType::TWO_PLUS_TWO, 'row_count' => 12, 'features' => ['TV', 'İkram']],
            ['company' => 'karadeniz-jet', 'name' => 'Karadeniz Nova', 'code' => 'KDJ-4206', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['Wi-Fi', 'USB']],
            ['company' => 'metroline', 'name' => 'Metroline Sapphire', 'code' => 'MET-4207', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['Wi-Fi', 'Priz']],
            ['company' => 'guven-turizm', 'name' => 'Güven Cityline', 'code' => 'GVT-4208', 'layout' => BusLayoutType::TWO_PLUS_ONE, 'row_count' => 14, 'features' => ['USB', 'İkram']],
        ];

        foreach ($fleet as $item) {
            $company = $companies->get($item['company']);
            if (!$company) {
                continue;
            }

            $bus = Bus::query()->updateOrCreate(
                ['code' => $item['code']],
                [
                    'company_id' => $company->id,
                    'name' => $item['name'],
                    'layout_type' => $item['layout'],
                    'seat_capacity' => $item['layout']->seatsPerRow() * $item['row_count'],
                    'row_count' => $item['row_count'],
                    'features' => $item['features'],
                    'is_active' => true,
                ],
            );

            $seatLayoutService->syncBusSeats($bus);
        }
    }
}
