<?php

namespace App\Models;

use App\Database\Relations\HasNear;
use App\Geo\Coordinates;
use App\Geo\Distance;
use App\Geo\Haversine;
use App\Models\Concerns\Locatable;
use Database\Factories\CityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class City extends Model implements Locatable
{
    /** @use HasFactory<CityFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'location',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'location' => Coordinates::class,
        ];
    }

    public function coffeeShops(): HasNear
    {
        return new HasNear($this, new CoffeeShop(), new Distance(500));
    }

    public function coordinates(): Coordinates
    {
        return $this->location;
    }

    public function distance(Locatable|Coordinates $other): Distance
    {
        if ($other instanceof Locatable) {
            $other = $other->coordinates();
        }

        return (new Haversine($this->coordinates(), $other))->distance();
    }
}
