<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            ['name' => 'Anadolu Seyahat', 'rating' => 4.6, 'theme_color' => '#113e67', 'service_badges' => ['Wi-Fi', 'USB', 'İkram'], 'description' => 'Uzun yol konforunu kurumsal hizmet anlayışıyla birleştiren geniş sefer ağı.'],
            ['name' => 'Güven Turizm', 'rating' => 4.4, 'theme_color' => '#0f766e', 'service_badges' => ['Priz', 'İkram'], 'description' => 'İç hat ağı güçlü, dakik kalkışlarıyla bilinen güven odaklı firma.'],
            ['name' => 'Metroline', 'rating' => 4.3, 'theme_color' => '#1e3a8a', 'service_badges' => ['Wi-Fi', 'TV'], 'description' => 'Büyük şehirler arasında sık sefer düzenleyen modern filo yönetimi.'],
            ['name' => 'Pamuk Travel', 'rating' => 4.5, 'theme_color' => '#0f766e', 'service_badges' => ['USB', 'Kulaklık'], 'description' => 'Ege ve Akdeniz hattında güçlü operasyon sunan premium segment taşıyıcı.'],
            ['name' => 'Varan Express', 'rating' => 4.7, 'theme_color' => '#0b132b', 'service_badges' => ['Wi-Fi', 'Priz', 'İkram'], 'description' => 'Gece seferlerinde yüksek konfor ve geniş koltuk aralığı sunan premium marka.'],
            ['name' => 'Kamilim Tur', 'rating' => 4.2, 'theme_color' => '#14532d', 'service_badges' => ['USB', 'İkram'], 'description' => 'Yoğun terminal ağıyla Anadolu rotalarında yaygın hizmet sağlayan taşıyıcı.'],
            ['name' => 'Uludağ Seyahat', 'rating' => 4.4, 'theme_color' => '#134e4a', 'service_badges' => ['Wi-Fi', '220V Priz'], 'description' => 'Marmara çıkışlı seferlerde kurumsal ve sakin yolculuk deneyimi.'],
            ['name' => 'Ege Vip', 'rating' => 4.5, 'theme_color' => '#0f4c81', 'service_badges' => ['VIP Servis', 'USB'], 'description' => 'Batı hatlarında seçkin mola noktaları ve ferah koltuk düzeni sunar.'],
            ['name' => 'İç Anadolu Turizm', 'rating' => 4.3, 'theme_color' => '#7c2d12', 'service_badges' => ['İkram', 'TV'], 'description' => 'Başkent merkezli, geniş iç Anadolu ağında yüksek sefer disipliniyle öne çıkar.'],
            ['name' => 'Karadeniz Jet', 'rating' => 4.4, 'theme_color' => '#075985', 'service_badges' => ['Wi-Fi', 'İkram'], 'description' => 'Karadeniz sahil hattında hızlı ve güven veren bağlantılar sunar.'],
        ];

        foreach ($companies as $company) {
            Company::query()->updateOrCreate(
                ['name' => $company['name']],
                [
                    'slug' => Str::slug($company['name']),
                    'description' => $company['description'],
                    'rating' => $company['rating'],
                    'theme_color' => $company['theme_color'],
                    'service_badges' => $company['service_badges'],
                    'is_active' => true,
                ],
            );
        }
    }
}
