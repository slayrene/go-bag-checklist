<?php

namespace Database\Factories;

use App\Models\Division;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Division>
 */
class DivisionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement([
                'Policy Coordination and Monitoring Division',
                'Information Technology Management Unit',
                'Human Resource Management Division',
                'Financial Accounting Division',
            ]),
            'code'      => fake()->unique()->word(),
            'user_id'   => User::factory(),
        ];
    }
}
