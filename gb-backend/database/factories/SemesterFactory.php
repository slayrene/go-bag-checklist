<?php

namespace Database\Factories;

use App\Models\Semester;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Semester>
 */
class SemesterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'First Semester',
                'Second Semester',
            ]),
            'year'          => fake()->unique()->numberBetween(2000, 2050),
            'start_date'    => fake()->date(),
            'end_date'      => fake()->date(),
        ];
    }
}
