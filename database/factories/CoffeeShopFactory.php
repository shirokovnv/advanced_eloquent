<?php

namespace Database\Factories;

use App\Geo\Coordinates;
use App\Models\CoffeeShop;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShop>
 */
class CoffeeShopFactory extends Factory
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
            'name' => $this->faker->streetName,
            'location' => new Coordinates($randomLatitude, $randomLongitude)
        ];
    }
}
