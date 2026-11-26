<?php

namespace Database\Factories;

use App\Models\Academy;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        // Fecha de inicio en los próximos 3 meses y fin entre 1 y 9 meses después
        $start = fake()->dateTimeBetween('now', '+3 months');
        $end   = fake()->dateTimeBetween((clone $start)->modify('+1 month'), (clone $start)->modify('+9 months'));

        return [
            'academy_id'  => Academy::factory(),   // si no se indica (con ->for($academy)), crea una academia nueva
            'name'        => fake()->randomElement([
                'Programación en PHP', 'Laravel desde cero', 'JavaScript moderno', 'Bases de datos SQL',
                'Docker para desarrolladores', 'Diseño web con CSS', 'Inglés B2', 'Ofimática avanzada',
            ]),
            'description' => fake()->paragraph(),
            'start_date'  => $start->format('Y-m-d'),
            'end_date'    => $end->format('Y-m-d'),
            'capacity'    => fake()->numberBetween(5, 30),
        ];
    }
}
