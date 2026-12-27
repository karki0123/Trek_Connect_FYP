<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Trail;
use App\Models\TrekRoute;
use Illuminate\Database\Seeder;

/**
 * Coordinates and distances: (c) OpenStreetMap contributors, via Overture Maps 2026-12-16.
 * Elevations and walking times: the guides linked above each trek.
 * Where a stop splits a guide's leg, the time is shared by distance.
 * Trails are stored once, in the walking direction.
 * accommodation_cost is left empty because the guides disagree on room prices.
 */
class TrekRouteSeeder extends Seeder
{
    public function run(): void
    {
        // [name, type, latitude, longitude, elevation m, km from previous stop, minutes from previous stop]

        // magicalnepal.com/travel-guide/everest/everest-base-camp-distance
        // Pangboche, Thukla and the Lobuche to Gorak Shep time: stingynomads.com/everest-base-camp-trek-itinerary-nepal
        $this->addTrek([
            'route_name' => 'Everest Base Camp',
            'region' => 'Everest',
            'difficulty_level' => 'challenging',
            'duration_days' => 14,
            'max_altitude' => 5364,
            'description' => 'Walk through Sherpa villages and past Tengboche Monastery to the foot of Mount Everest.',
        ], [
            ['Lukla', 'village', 27.68897, 86.73067, 2860],
            ['Phakding', 'village', 27.74013, 86.71269, 2610, 7.3, 210],
            ['Namche Bazaar', 'village', 27.80417, 86.70980, 3440, 10.2, 330],
            ['Tengboche', 'village', 27.83581, 86.76461, 3867, 9.3, 330],
            ['Pangboche', 'village', 27.85578, 86.79017, 3940, 3.9, 140],
            ['Dingboche', 'village', 27.89352, 86.83094, 4410, 6.8, 250],
            ['Thukla', 'teahouse', 27.92371, 86.80551, 4600, 4.8, 165],
            ['Lobuche', 'teahouse', 27.94809, 86.81010, 4940, 3.0, 105],
            ['Gorak Shep', 'teahouse', 27.98068, 86.82893, 5164, 4.5, 135],
            ['Everest Base Camp', 'checkpoint', 27.99966, 86.84879, 5364, 3.4, 150],
        ]);

        // acethehimalaya.com/trip/annapurna-circuit-trek
        // Gunsang elevation: AWS Terrain Tiles (elevation-tiles-prod)
        // Thorong La day times: mustangtreknepal.com/thorong-phedi-to-muktinath-trek-distance
        $this->addTrek([
            'route_name' => 'Annapurna Circuit',
            'region' => 'Annapurna',
            'difficulty_level' => 'challenging',
            'duration_days' => 13,
            'max_altitude' => 5416,
            'description' => 'Cross the high Thorong La pass from the green Marsyangdi valley to the dry landscape of Mustang.',
        ], [
            ['Dharapani', 'village', 28.51900, 84.35838, 1860],
            ['Chame', 'village', 28.55073, 84.24235, 2670, 15.4, 330],
            ['Upper Pisang', 'village', 28.61636, 84.15303, 3300, 13.8, 390],
            ['Ngawal', 'village', 28.64902, 84.10125, 3660, 9.8, 270],
            ['Manang', 'village', 28.66611, 84.02312, 3540, 9.5, 210],
            ['Gunsang', 'teahouse', 28.68453, 83.99873, 3920, 3.9, 135],
            ['Yak Kharka', 'teahouse', 28.72272, 83.97380, 4050, 5.6, 195],
            ['Thorong Phedi', 'teahouse', 28.77678, 83.97264, 4525, 6.9, 330],
            ['Thorong La', 'checkpoint', 28.79353, 83.93876, 5416, 5.1, 225],
            ['Muktinath', 'village', 28.81692, 83.87145, 3760, 8.9, 225],
        ]);

        // nepalhikingteam.com/langtang-valley-trek-distance-guide
        // Langtang to Kyanjin time: himalayanhero.com/blog/langtang-valley-trek-distance-and-elevation
        // Lama Hotel and Ghoda Tabela are not on the map: placed on the trail by elevation, so approximate.
        $this->addTrek([
            'route_name' => 'Langtang Valley',
            'region' => 'Langtang',
            'difficulty_level' => 'moderate',
            'duration_days' => 8,
            'max_altitude' => 4984,
            'description' => 'Follow the Langtang river through forest to Kyanjin Gompa, with a day hike up Tserko Ri.',
        ], [
            ['Syabrubesi', 'village', 28.16457, 85.34274, 1550],
            ['Lama Hotel', 'teahouse', 28.16134, 85.42973, 2470, 10.2, 330],
            ['Ghoda Tabela', 'teahouse', 28.20040, 85.45996, 3020, 5.7, 210],
            ['Langtang Village', 'village', 28.21506, 85.49687, 3430, 4.5, 150],
            ['Kyanjin Gompa', 'village', 28.21239, 85.56659, 3870, 7.9, 210],
            ['Tserko Ri', 'checkpoint', 28.21324, 85.60045, 4984, 4.8, 195],
        ]);

        // excellenttrek.com/?p=3152 and stingynomads.com/mardi-himal-trek-itinerary-nepal
        // Camp times: himalayatrip.com/how-long-is-mardi-himal-trek
        // Badal Danda, base camp and Siding times: nepalhikingteam.com/a-complete-guide-of-mardi-himal-trek
        $this->addTrek([
            'route_name' => 'Mardi Himal',
            'region' => 'Annapurna',
            'difficulty_level' => 'moderate',
            'duration_days' => 5,
            'max_altitude' => 4500,
            'description' => 'A short ridge walk through rhododendron forest to close views of Machhapuchhre.',
        ], [
            ['Kande', 'village', 28.29265, 83.82330, 1770],
            ['Deurali', 'teahouse', 28.32992, 83.83003, 2100, 5.7, 240],
            ['Forest Camp', 'teahouse', 28.38307, 83.84343, 2520, 7.9, 300],
            ['Low Camp', 'teahouse', 28.40316, 83.85704, 2985, 3.5, 180],
            ['Badal Danda', 'teahouse', 28.41499, 83.85454, 3210, 1.5, 75],
            ['High Camp', 'teahouse', 28.43349, 83.86776, 3550, 2.6, 135],
            ['Mardi Himal Base Camp', 'checkpoint', 28.46409, 83.90148, 4500, 5.8, 180],
        ]);

        // The usual way down starts from High Camp, so the route branches there.
        $mardi = TrekRoute::where('route_name', 'Mardi Himal')->first();
        $highCamp = $mardi->locations()->where('location_name', 'High Camp')->first();
        $this->addStop($mardi, $highCamp, ['Siding', 'village', 28.38481, 83.87472, 1885, 8.2, 300]);
    }

    private function addTrek(array $route, array $stops): void
    {
        $trek = TrekRoute::updateOrCreate(['route_name' => $route['route_name']], $route);
        $previous = null;

        foreach ($stops as $stop) {
            $previous = $this->addStop($trek, $previous, $stop);
        }
    }

    private function addStop(TrekRoute $trek, ?Location $previous, array $stop): Location
    {
        $location = $trek->locations()->updateOrCreate(['location_name' => $stop[0]], [
            'location_type' => $stop[1],
            'latitude' => $stop[2],
            'longitude' => $stop[3],
            'elevation' => $stop[4],
        ]);

        if ($previous) {
            Trail::updateOrCreate([
                'start_location_id' => $previous->id,
                'end_location_id' => $location->id,
            ], [
                'distance_km' => $stop[5],
                'walking_time' => $stop[6],
                'elevation_change' => $location->elevation - $previous->elevation,
            ]);
        }

        return $location;
    }
}
