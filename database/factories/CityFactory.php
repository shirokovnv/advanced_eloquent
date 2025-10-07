<?php

namespace Database\Factories;

use App\Geo\Coordinates;
use App\Models\City;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<City>
 */
class CityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * @throws \Exception
     */
    public function definition(): array
    {
        $randomLatitude = (float) random_int(-100, 100);
        $randomLongitude = (float) random_int(-100, 100);

        return [
            'name' => $this->faker->city,
            'location' => new Coordinates($randomLatitude, $randomLongitude)
        ];
    }
}
