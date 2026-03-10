<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TeacherClasses>
 */
class TeacherClassesFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    public function definition(): array
    {
        $basic = ['basic !',
                'basic 2','basic 3','basic 4','basic 5','basic 7', 'basic 8', 'basic 9'
            ];
        return [
            'name'=>fake()->randomElement($basic),
            'school_id'=> \app\Models\schools::inRandomOrder()->first()->id
        ];
    }
}
