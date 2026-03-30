<?php

namespace Database\Factories;

use App\Models\Gobag;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Gobag>
 */
class GobagFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id'       => User::factory(),
            'semester_id'   => Semester::factory(),
            'status'        => 'draft',
            'submitted_at'  => '2024-01-12 10:00:00',
        ];
    }
}
