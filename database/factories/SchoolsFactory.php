<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
 */
class SchoolsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'=>fake()->company(),
            'location'=>fake()->address(),
                        'user_id'=>\App\Models\user::inRandomOrder()->first()->id,
            'logo'=>fake()->randomAscii(),
            'type'=>fake()->randomElement(['government','private']),
        
        ];
    }
}
