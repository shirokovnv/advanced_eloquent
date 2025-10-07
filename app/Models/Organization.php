<?php

namespace App\Models;

use App\Database\Relations\HasFaker;
use Database\Factories\OrganizationFactory;
use Faker\Generator;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    /** @use HasFactory<OrganizationFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
    ];

    public function members(): HasFaker
    {
        return new HasFaker($this, Instructor::class, 5, 10, function(Generator $faker){
            return [
                'name' => $faker->name
            ];
        });
    }
}
