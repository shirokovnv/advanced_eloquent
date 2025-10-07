<?php

namespace App\Models;

use App\Geo\Coordinates;
use App\Geo\Distance;
use App\Geo\Haversine;
use App\Models\Concerns\Locatable;
use Database\Factories\CoffeeShopFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoffeeShop extends Model implements Locatable
{
    /** @use HasFactory<CoffeeShopFactory> */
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
