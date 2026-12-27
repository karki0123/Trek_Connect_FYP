<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Trail;
use App\Models\TrekRoute;
use Database\Seeders\TrekRouteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TrekRouteSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeding_twice_gives_four_connected_treks(): void
    {
        $this->seed(TrekRouteSeeder::class);
        $this->seed(TrekRouteSeeder::class);

        $this->assertSame(4, TrekRoute::count());
        $this->assertSame(34, Location::count());
        $this->assertSame(30, Trail::count());

        foreach (TrekRoute::with('locations')->get() as $trek) {
            $this->assertEquals($trek->max_altitude, $trek->locations->max('elevation'));
        }

        foreach (Trail::with('startLocation', 'endLocation')->get() as $trail) {
            $this->assertSame($trail->startLocation->trek_route_id, $trail->endLocation->trek_route_id);

            // Above 3,000 m, the next place to sleep must be at most 500 m higher.
            if ($trail->startLocation->elevation > 3000 && $trail->endLocation->location_type !== 'checkpoint') {
                $this->assertLessThanOrEqual(500, $trail->elevation_change);
            }
        }
    }
}
