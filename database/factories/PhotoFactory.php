<?php

namespace Database\Factories;

use App\Models\Photo;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Photo>
 */
class PhotoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'trip_id' => Trip::factory(),
            'picsum_id' => fake()->numberBetween(1000, 1084),
            'width' => 1500,
            'height' => 1000,
            'caption' => fake()->sentence(4),
            'position' => 0,
        ];
    }
}
