<?php

namespace Database\Factories;

use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'          => fake()->firstName(),
            'surname'       => fake()->lastName(),
            'email'         => fake()->unique()->safeEmail(),   // unique(): la columna email es única
            'phone'         => fake()->numerify('6########'),
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'),   // mayor de edad
        ];
    }
}
