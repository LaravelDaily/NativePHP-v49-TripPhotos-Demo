<?php

namespace Database\Factories;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trip>
 */
class TripFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $startedOn = fake()->dateTimeBetween('-1 year', '-1 week');

        return [
            'title' => fake()->city(),
            'region' => fake()->country(),
            'summary' => fake()->sentence(12),
            'started_on' => $startedOn,
            'ended_on' => (clone $startedOn)->modify('+6 days'),
        ];
    }
}
