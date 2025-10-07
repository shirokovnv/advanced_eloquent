<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Geo\Coordinates;
use App\Geo\Haversine;
use App\Models\City;
use App\Models\CoffeeShop;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Seeder;
use Illuminate\Support\Arr;

class DemoThreeSeeder extends Seeder
{
    protected const NAMES = [
        // Major National Chains
        "Starbucks",
        "Dunkin'",
        "Peet's Coffee",
        "The Coffee Bean & Tea Leaf",
        "Caribou Coffee",
        "Tim Hortons",
        "Dutch Bros Coffee",
        "Biggby Coffee",
        "Scooter's Coffee",
        "Black Rock Coffee Bar",

        // Third Wave Coffee Pioneers
        "Blue Bottle Coffee",
        "Intelligentsia Coffee",
        "Counter Culture Coffee",
        "Stumptown Coffee Roasters",
        "Philz Coffee",

        // Regional Chains & Notable Independents
        "Joe Coffee",
        "Irving Farm Coffee Roasters",
        "Gregory's Coffee",
        "Birch Coffee",
        "Variety Coffee Roasters",
        "Coffee Project",
        "Grumpy Coffee",
        "Caffe Ladro",
        "PT's Coffee Roasting Co.",
        "Madcap Coffee",
        "Ritual Coffee Roasters",
        "Four Barrel Coffee",
        "Sightglass Coffee",
        "Verve Coffee Roasters",
        "La Colombe Coffee Roasters",
        "George Howell Coffee",
        "Gimme! Coffee",
        "Toby's Estate Coffee",
        "Bluestone Lane",
        "Think Coffee",
        "Cafe Grumpy",
        "Ninth Street Espresso",
        "Abraco",
        "Happy Bones",
        "Everyman Espresso",
        "Culture Espresso",
        "Gasoline Alley Coffee",
        "Hi-Collar",
        "Cafe Integral",
        "Partners Coffee",
        "Kobrick Coffee Co.",
        "Oren's Daily Roast",
        "McNulty's Tea & Coffee Co.",
        "Porto Rico Importing Co.",
        "Birch Coffee Co.",
        "Box Kite Coffee",
        "Café Henrie",
        "Dimes Market",
        "Ground Support Cafe",
        "Hungry Ghost",
        "Jack's Wife Freda",
        "Kaffe 1668",
        "Mud Coffee",
        "Oslo Coffee Roasters",
        "Pushcart Coffee",
        "Ralph's Coffee",
        "Sweetleaf Coffee Roasters",
        "The Roost",
        "Victrola Coffee Roasters",
        "Analog Coffee",
        "Coava Coffee Roasters",
        "Heart Coffee Roasters",
        "Never Coffee Lab",
        "Proud Mary Coffee",
        "Ruby Coffee Roasters",
        "Water Avenue Coffee",
        "Woodcat Coffee Bar",
        "Case Study Coffee",
        "Cognoscenti Coffee",
        "Go Get Em Tiger",
        "Groundwork Coffee",
        "Handsome Coffee Roasters",
        "Menotti's Coffee Stop",
        "République",
        "Republique Coffee Bar",
        "Sqirl",
        "The Conservatory for Coffee",
        "Tierra Mia Coffee",
        "Urth Caffé",
        "Caffe Luxxe",
        "Alfred Coffee",
        "Blue Star Donuts",
        "Dragonfly Coffee House",
        "Extracto Coffee Roasters",
        "Ristretto Roasters",
        "Sterling Coffee Roasters",
        "Stumptown Coffee Bar",
        "Barista",
        "Café Vita",
        "Cherry Street Coffee House",
        "Espresso Vivace",
        "Fuel Coffee",
        "Milstead & Co.",
        "Slate Coffee Roasters"
    ];

    public function run(): void
    {
        $this->createCities();
        $cities = City::query()->get();

        $this->createCoffeeShops($cities);
    }

    /**
     * @param Collection $cities
     * @return void
     * @throws \Exception
     */
    private function createCoffeeShops(Collection $cities): void
    {
        foreach ($cities as $city) {
            $shops = random_int(5, 20);

            for ($i = 0; $i < $shops; $i++) {
                CoffeeShop::create([
                    'name' => Arr::random(static::NAMES),
                    'location' => Haversine::random($city->coordinates(), 200, 1000),
                ]);
            }
        }
    }

    /**
     * @return void
     */
    private function createCities(): void
    {
        City::create(['name' => 'Москва', 'location' => new Coordinates( 55.7558, 37.6173)]);
        City::create(['name' => 'Санкт-Петербург', 'location' => new Coordinates(59.9343, 30.3351)]);
        City::create(['name' => 'Екатеринбург', 'location' => new Coordinates(56.8389, 60.6057)]);
        City::create(['name' => 'Новосибирск', 'location' => new Coordinates(55.0084, 82.9357)]);
        City::create(['name' => 'Нижний Новгород', 'location' => new Coordinates(56.3269, 44.0075)]);
    }
}
