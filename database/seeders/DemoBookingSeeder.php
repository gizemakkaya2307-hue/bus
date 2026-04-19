<?php

namespace Database\Seeders;

use App\Models\Trip;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Database\Seeder;

class DemoBookingSeeder extends Seeder
{
    public function run(): void
    {
        $bookingService = app(BookingService::class);
        $demoUser = User::query()->where('email', 'kullanici@otobus.com')->first();
        $sampleUser = User::query()->where('email', 'ornek.yolcu@otobus.com')->first();

        $twoPlusTwoTrip = Trip::query()
            ->whereHas('bus', fn ($query) => $query->where('layout_type', '2+2'))
            ->with('bus.seats')
            ->orderBy('departure_at')
            ->first();

        $twoPlusOneTrip = Trip::query()
            ->whereHas('bus', fn ($query) => $query->where('layout_type', '2+1'))
            ->with('bus.seats')
            ->orderBy('departure_at')
            ->skip(1)
            ->first();

        if (!$demoUser || !$sampleUser || !$twoPlusTwoTrip || !$twoPlusOneTrip) {
            return;
        }

        if ($demoUser->bookings()->exists()) {
            return;
        }

        $seat1 = $twoPlusTwoTrip->bus->seats->firstWhere('seat_number', '1');
        $seat3 = $twoPlusTwoTrip->bus->seats->firstWhere('seat_number', '3');
        $seat4 = $twoPlusTwoTrip->bus->seats->firstWhere('seat_number', '4');
        $singleSeat = $twoPlusOneTrip->bus->seats->firstWhere('seat_number', '3');

        $femaleBooking = $bookingService->startBooking($sampleUser, $twoPlusTwoTrip, [
            ['seat_id' => $seat1->id, 'gender' => 'female'],
        ]);

        $bookingService->updatePassengers($femaleBooking, [[
            'bus_seat_id' => $seat1->id,
            'first_name' => 'Elif',
            'last_name' => 'Yıldırım',
            'identity_number' => '10000000146',
            'phone' => '05443332211',
            'email' => 'ornek.yolcu@otobus.com',
            'gender' => 'female',
        ]]);

        $bookingService->confirmPayment($femaleBooking, [
            'card_holder_name' => 'Ornek Yolcu',
            'card_number' => '4111 1111 1111 1111',
            'expiry_month' => '12',
            'expiry_year' => '29',
            'cvv' => '123',
        ]);

        $mixedBooking = $bookingService->startBooking($demoUser, $twoPlusTwoTrip, [
            ['seat_id' => $seat3->id, 'gender' => 'female'],
            ['seat_id' => $seat4->id, 'gender' => 'male'],
        ]);

        $bookingService->updatePassengers($mixedBooking, [
            [
                'bus_seat_id' => $seat3->id,
                'first_name' => 'Zeynep',
                'last_name' => 'Kaya',
                'identity_number' => '10000000146',
                'phone' => '05551234567',
                'email' => 'kullanici@otobus.com',
                'gender' => 'female',
            ],
            [
                'bus_seat_id' => $seat4->id,
                'first_name' => 'Mert',
                'last_name' => 'Kaya',
                'identity_number' => '10000000146',
                'phone' => '05551234567',
                'email' => 'kullanici@otobus.com',
                'gender' => 'male',
            ],
        ]);

        $bookingService->confirmPayment($mixedBooking, [
            'card_holder_name' => 'Demo Kullanıcı',
            'card_number' => '5555 5555 5555 4444',
            'expiry_month' => '11',
            'expiry_year' => '30',
            'cvv' => '456',
        ]);

        $singleBooking = $bookingService->startBooking($demoUser, $twoPlusOneTrip, [
            ['seat_id' => $singleSeat->id, 'gender' => 'male'],
        ]);

        $bookingService->updatePassengers($singleBooking, [[
            'bus_seat_id' => $singleSeat->id,
            'first_name' => 'Kerem',
            'last_name' => 'Aydın',
            'identity_number' => '10000000146',
            'phone' => '05551234567',
            'email' => 'kullanici@otobus.com',
            'gender' => 'male',
        ]]);

        $bookingService->confirmPayment($singleBooking, [
            'card_holder_name' => 'Demo Kullanıcı',
            'card_number' => '4012 8888 8888 1881',
            'expiry_month' => '09',
            'expiry_year' => '28',
            'cvv' => '321',
        ]);

        $demoUser->favoriteRoutes()->updateOrCreate(
            ['origin_city_id' => $twoPlusTwoTrip->origin_city_id, 'destination_city_id' => $twoPlusTwoTrip->destination_city_id],
            ['label' => 'Sık Gittiğim Hat', 'search_count' => 4, 'last_used_at' => now()],
        );

        $demoUser->recentSearches()->updateOrCreate(
            [
                'origin_city_id' => $twoPlusOneTrip->origin_city_id,
                'destination_city_id' => $twoPlusOneTrip->destination_city_id,
                'travel_date' => $twoPlusOneTrip->departure_at->toDateString(),
            ],
            [
                'passenger_count' => 1,
                'last_searched_at' => now(),
            ],
        );
    }
}
