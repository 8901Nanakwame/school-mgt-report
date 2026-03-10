<?php

namespace Database\Factories;

use App\Models\schoolclasses;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\subjects>
 */
class SubjectsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [


                'name'=>fake()->shuffleArray(['math','science',' geography','theory ']),
                'schoolclasses_id'=>schoolclasses::inRandomOrder() ->id
        ];
    }
}
