<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\schoolclasses>
 */
class schoolclassesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'name'=>fake()->shuffleArray(['basic q','bacis 2',' basic 3',' basic 4','basic 5']),
            'schools_id'=>\app\Models\schools::inRandomOrder()->first()->id
        ];
    }
}
