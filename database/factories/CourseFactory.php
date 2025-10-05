<?php

namespace Database\Factories;

use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     * @throws \Exception
     */
    public function definition(): array
    {
        $instructorIds = Instructor::query()->get()->pluck('id')->toArray();
        $randomIds = $this->faker->randomElements($instructorIds, random_int(1, 4));

        return [
            'title' => $this->faker->sentence,
            'instructor_ids' => implode(',', $randomIds)
        ];
    }
}
