<?php

namespace Tests\Feature;

use App\Models\City;
use App\Models\FavoriteRoute;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoriteRouteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_the_same_route_again_and_search_count_increases(): void
    {
        $user = User::factory()->create();
        $origin = City::factory()->create();
        $destination = City::factory()->create();

        $payload = [
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
        ];

        $this->actingAs($user)
            ->from(route('home'))
            ->post(route('favorites.store'), $payload)
            ->assertRedirect(route('home'));

        $this->actingAs($user)
            ->from(route('favorites.index'))
            ->post(route('favorites.store'), $payload)
            ->assertRedirect(route('favorites.index'));

        $favoriteRoute = FavoriteRoute::query()->first();

        $this->assertNotNull($favoriteRoute);
        $this->assertSame(2, $favoriteRoute->search_count);
    }

    public function test_user_can_remove_favorite_route(): void
    {
        $user = User::factory()->create();
        $favoriteRoute = FavoriteRoute::query()->create([
            'user_id' => $user->id,
            'origin_city_id' => City::factory()->create()->id,
            'destination_city_id' => City::factory()->create()->id,
            'label' => 'Hafta Sonu',
            'search_count' => 1,
            'last_used_at' => now(),
        ]);

        $this->actingAs($user)
            ->from(route('favorites.index'))
            ->delete(route('favorites.destroy', $favoriteRoute))
            ->assertRedirect(route('favorites.index'));

        $this->assertDatabaseMissing('favorite_routes', [
            'id' => $favoriteRoute->id,
        ]);
    }
}
