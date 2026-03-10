<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\students;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\students>
 */
class StudentsFactory extends factory{

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [

            'first_name' => fake()->firstName(),
            'last_name' => fake()->lastName(),
            'other_name' => fake()->lastName(),
            'gender' => fake()->randomElement(['male', 'femal']),
            'schools_id'=>\App\Models\schools::inRandomOrder()->id,
            'schoolclasses_id'=>\App\Models\schoolclasses::inRandomOrder()->id,

        ];
    }
}
