<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use App\Geo\Coordinates;
use App\Geo\Distance;

interface Locatable
{
    public function coordinates(): Coordinates;

    public function distance(Locatable|Coordinates $other): Distance;
}
