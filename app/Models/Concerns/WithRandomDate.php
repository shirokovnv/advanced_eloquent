<?php

declare(strict_types=1);

namespace App\Models\Concerns;

use Carbon\Carbon;

trait WithRandomDate
{
    public function randomDate(int $daysInterval): Carbon
    {
        $now = Carbon::now();

        $start = $now->copy()->subDays($daysInterval);
        $end = $now->copy();

        $randomTimestamp = rand($start->timestamp, $end->timestamp);
        return Carbon::createFromTimestamp($randomTimestamp);
    }
}
